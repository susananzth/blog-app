<div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 max-w-lg w-full mx-auto text-center">
        <div class="mb-6">
            <i class="fas fa-envelope-open-text text-5xl text-app-primary mb-4"></i>
            <h2 class="text-2xl font-bold text-gray-800">{{ __('Verify your email') }}</h2>
            <p class="text-gray-600 mt-4 leading-relaxed">
                {{ __('Thank you for registering. Before you begin, could you please verify your email address by clicking on the link we just sent you?') }}
            </p>
            <p class="text-sm text-gray-500 mt-2">
                {{ __('If you did not receive the email, we will gladly send you another one.') }}
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-lg text-sm font-medium border border-green-200">
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <div class="space-y-4">
            <x-button wire:click="sendVerification" variant="primary" class="w-full">
                {{ __('Resend Verification Email') }}
            </x-button>

            <button wire:click="logout" class="text-sm text-gray-500 hover:text-gray-800 underline decoration-gray-300 hover:decoration-gray-800 transition">
                {{ __('Log Out') }}
            </button>
        </div>
    </div>
</div>
