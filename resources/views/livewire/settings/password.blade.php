<x-settings.layout :heading="__('Update Password')" :subheading="__('Ensure your account is using a long, random password to stay secure.')">
    <form wire:submit="updatePassword" class="space-y-6 max-w-xl">

        <x-forms.input
            :label="__('Current Password')"
            name="current_password"
            type="password"
            wireModel="current_password"
            required
            viewable
        />

        <x-forms.input
            :label="__('New Password')"
            name="password"
            type="password"
            wireModel="password"
            required
            viewable
        />

        <x-forms.input
            :label="__('Confirm Password')"
            name="password_confirmation"
            type="password"
            wireModel="password_confirmation"
            required
            viewable
        />

        <div class="flex justify-end pt-4">
            <x-button type="submit">
                {{ __('Update') }}
            </x-button>
        </div>
    </form>
</x-settings.layout>
