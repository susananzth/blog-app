<x-settings.layout :heading="__('Profile Information')" :subheading="__("Update your account's profile information and email address")">
    <div class="mb-6 flex justify-center">
        <img
            src="{{ ($imageEdit != null ) ? asset('storage/images/'.$imageEdit) : asset('img/profile.png') }}"
            class="rounded-full shadow-lg dark:shadow-black/30 w-40" />
    </div>
    <form wire:submit="updateProfileInformation" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @csrf

        <x-forms.input
            name="first_name"
            wireModel="First name"
            :label="__('First name')"
            required
            autofocus
            maxlength="150"
        />

        <x-forms.input
            name="last_name"
            wireModel="last_name"
            :label="__('Last name')"
            required
            maxlength="150"
        />

        <x-forms.select
            name="document_type_id"
            :label="__('Document number')"
            required
            wireModel="document_type_id"
            :options="$documents"
            :placeholder="__('Please select')"
        />

        <x-forms.input
            name="document_number"
            wireModel="document_number"
            :label="__('Document number')"
            required
            maxlength="50"
        />

        <x-forms.select
            name="phone_code_id"
            :label="__('Phone code')"
            required
            wireModel="phone_code_id"
            :options="$phone_codes"
            :placeholder="__('Please select')"
        />

        <x-forms.input
            name="phone"
            wireModel="phone"
            :label="__('Teléfono')"
            required
            type="tel"
            placeholder="999111555"
            maxlength="50"
        />

        <x-forms.select
            name="country_id"
            :label="__('Country')"
            required
            wireModel="country_id"
            :options="$countries"
            :placeholder="__('Please select')"
            class="col-span-2"
        />

        <x-forms.select
            name="state_id"
            :label="__('State')"
            required
            wireModel="state_id"
            :options="$states"
            :placeholder="__('Please select')"
        />

        <x-forms.select
            name="city_id"
            :label="__('City')"
            required
            wireModel="city_id"
            :options="$cities"
            :placeholder="__('Please select')"
        />

        <x-forms.input
            name="address"
            wireModel="address"
            :label="__('Address')"
            required
            maxlength="255"
            class="col-span-2"
        />

        <x-forms.input
            name="username"
            wireModel="username"
            maxlength="50"
            :label="__('User')"
            maxlength="50"
            required
        />

        <x-forms.file
            name="image"
            wireModel="image"
            :label="__('Image')"
            required
        />

        <x-forms.input
            name="email"
            wireModel="email"
            :label="__('Email')"
            type="email"
            required
            maxlength="150"
            placeholder="tu@email.com"
            class="col-span-2"
        />

        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
            <div class="bg-yellow-50 p-4 rounded-md border border-yellow-200">
                <p class="text-sm text-yellow-800">
                    {{ __('Your email address is unverified.') }}
                    <button wire:click.prevent="resendVerificationNotification" class="underline text-yellow-900 hover:text-yellow-700 font-bold">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="mt-2 font-medium text-green-600 text-sm">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            </div>
        @endif

        <div class="flex justify-end pt-4">
            <x-button type="submit">
                {{ __('Update') }}
            </x-button>
        </div>
    </form>

    <div class="border-t my-8"></div>

    <livewire:settings.delete-user-form />
</x-settings.layout>
