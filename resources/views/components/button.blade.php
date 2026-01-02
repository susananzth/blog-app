@props([
    'variant' => 'primary',
    'type' => 'button',
    'disabled' => false,
    'icon' => null,
])

@php
    $baseClasses = "inline-flex items-center justify-center px-6 py-3 border text-sm font-bold rounded-lg transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transform hover:scale-105 active:scale-95";

    $variants = [
        'primary' => 'bg-app-primary text-white border-transparent hover:bg-app-secondary focus:ring-app-primary shadow-lg shadow-app-secondary/50',
        'secondary' => 'bg-gray-800 text-app-secondary border-app-primary hover:bg-app-primary focus:ring-app-primary',
        'danger' => 'bg-red-600 text-white border-transparent hover:bg-red-700 focus:ring-red-500 shadow-lg shadow-red-300/50',
        'outline' => 'bg-transparent text-gray-800 border-gray-800 hover:bg-gray-800 hover:text-white focus:ring-gray-800',
    ];

    $buttonClasses = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => $buttonClasses]) }}
    @if($disabled) disabled @endif
    {{-- Esto deshabilita el botón automáticamente mientras Livewire carga --}}
    wire:loading.attr="disabled"
    wire:loading.class="opacity-75 cursor-wait"
>
    {{--
        SPINNER INTELIGENTE:
        Solo se muestra cuando Livewire está cargando (wire:loading).
    --}}
    <span wire:loading class="animate-spin mr-2">
        <i class="fas fa-spinner"></i>
    </span>

    {{ $slot }}

    {{-- Icono estático (opcional) --}}
    @if($icon)
        <i class="{{ $icon }} ml-2" wire:loading.remove></i>
    @endif
</button>
