<div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 max-w-md w-full mx-auto">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ __('Recover Password') }}</h2>
            <p class="text-sm text-gray-600">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </p>
        </div>

        <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

        <form wire:submit="sendPasswordResetLink" class="space-y-6">
            <x-forms.input
                name="email"
                wireModel="email"
                :label="__('Email')"
                type="email"
                required
                autofocus
                placeholder="tu@email.com"
                icon="fas fa-envelope"
            />

            <x-button variant="primary" type="submit" class="w-full">
                {{ __('Email Password Reset Link') }}
            </x-button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-sm text-gray-600">
                {{ __('Did you remember?') }}
                <a href="{{ route('login') }}" class="text-app-primary hover:text-app-secondary font-medium transition duration-150">
                    {{ __('Return to login') }}
                </a>
            </p>
        </div>
    </div>
</div>
