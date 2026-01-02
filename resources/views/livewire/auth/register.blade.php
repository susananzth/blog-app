<div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        <x-auth-header :title="__('Create an account')" :description="__('Ingrese sus datos a continuación para crear su cuenta.')" />

        <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

        <form wire:submit="register" class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                :label="__('Phone')"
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

            <x-forms.input
                name="password"
                wireModel="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="new-password"
                viewable
            />

            <x-forms.input
                name="password_confirmation"
                wireModel="password_confirmation"
                :label="__('Confirm Password')"
                type="password"
                required
                viewable
            />

            <x-button variant="primary" type="submit" class="w-full">
                {{ __('Register') }}
            </x-button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-600">
                {{ __('Already registered?') }}
                <a href="{{ route('login') }}" class="text-app-primary hover:text-app-secondary font-medium">
                    {{ __('Log in') }}
                </a>
            </p>
        </div>
    </div>
</div>
