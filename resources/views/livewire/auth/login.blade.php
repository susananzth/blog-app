<div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">

        <x-auth-header
            :title="__('Log in')"
            :description="__('Log in to your account to post')"
        />

        <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

        <form method="POST" wire:submit="login" class="space-y-6">
            <x-forms.input
                name="email"
                wireModel="email"
                :label="__('Email')"
                type="email"
                required
                autofocus
                maxlength="150"
                autocomplete="email"
                placeholder="tu@email.com"
            />

            <x-forms.input
                name="password"
                wireModel="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('Password')"
                viewable
            />

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <x-checkbox
                    wireModel="remember"
                    :label="__('Remember me')"
                />

                @if (Route::has('password.request'))
                    <a class="text-sm text-app-primary hover:text-app-secondary font-medium"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <x-button variant="primary" type="submit" class="w-full">
                {{ __('Log in') }}
            </x-button>
        </form>

        @if (Route::has('register'))
            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    {{ __("Don't have an account?") }}
                    <a href="{{ route('register') }}"
                        class="text-app-primary hover:text-app-secondary font-medium">
                        {{ __('Register here') }}
                    </a>
                </p>
            </div>
        @endif
    </div>
</div>
