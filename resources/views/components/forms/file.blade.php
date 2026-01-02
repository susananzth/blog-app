@props([
    'label' => null,
    'name' => null,
    'accept' => '.jpg, .jpeg, .png',
    'wireModel' => null,
    'image' => ''
    'required' => false,
    'disabled' => false,
    'icon' => 'fas fa-upload',
])

@php
    switch ($image) {
        case '':
            $imagePreview = asset('img/profile.png');
            $text = __('Upload');
            break;
        case gettype($image) != 'string':
            $imagePreview = $image->temporaryUrl();
            $text = __('Modify');
            break;
        default:
            $imagePreview = asset('storage/images/'.$image);
            $text = __('Modify');
            break;
    }

    $inputId = $name ?: uniqid('input_');
    // Detectar error: busca en la bolsa de errores por el 'name' o por el 'wireModel'
    $errorKey = $name ?: $wireModel;
    $hasError = $errorKey && $errors->has($errorKey);

    $baseClasses = `
    cursor-pointer block mt-1 w-full tracking-widest
    inline-flex items-center justify-center
    px-6 py-3 border text-sm font-bold
    rounded-lg transition ease-in-out duration-200 focus:outline-none
    focus:ring-2 focus:ring-offset-2 disabled:opacity-50
    disabled:cursor-not-allowed transform hover:scale-105 active:scale-95
    bg-app-primary text-white border-transparent hover:bg-app-secondary
    focus:ring-app-primary shadow-lg shadow-app-secondary/50`,
@endphp

<div class="space-y-2">
    @if($label)
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-gray-800">
            {{ $label }}
            @if($required) <span class="text-red-500">*</span> @endif
        </label>
    @endif

    <div x-data="{ imagePreview: @js($imagePreview) }" class="relative flex">
        <label for="{{ $attributes['id'] }}" class="{{ $baseClasses }}"
        >
            <i class="{{ $icon }} mr-2"></i>
            {{ $label }}
            <input
                x-on:change="
                    const file = $event.target.files[0];
                    const reader = new FileReader();
                    reader.onload = (e) => { imagePreview = e.target.result; };
                    reader.readAsDataURL(file);
                "
                id="{{ $inputId }}"
                type="file"
                accept="{{ $accept }}"

                @if($name) name="{{ $name }}" @endif
                @if($required) required @endif
                @if($wireModel) wire:model="{{ $wireModel }}" @endif
                {{ $attributes->merge(['class' => 'hidden']) }}
            >
        </label>
        <div class="ml-1 flex-auto rounded-md">
            <img :src="imagePreview" class="max-h-2.37" alt="Imagen de portada">
        </div>
    </div>

    @if($hasError)
        <p class="text-red-500 text-sm font-medium mt-1">
            {{ $errors->first($errorKey) }}
        </p>
    @endif
</div>
