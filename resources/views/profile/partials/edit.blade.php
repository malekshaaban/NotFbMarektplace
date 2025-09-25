{{-- resources/views/profile/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Profile Information --}}
            <section>
                <header>
                    <h2 class="text-lg font-medium text-gray-100">
                        {{ __('Profile Information') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-400">
                        {{ __("Update your account's profile information and email address.") }}
                    </p>
                </header>

                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text"
                                      class="mt-1 block w-full"
                                      :value="old('name', $user->name)" required autofocus />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="bio" :value="__('Bio')" />
                        <textarea id="bio" name="bio" class="mt-1 block w-full rounded-md bg-gray-900 text-gray-300">{{ old('bio', $user->bio) }}</textarea>
                        <x-input-error class="mt-2" :messages="$errors->get('bio')" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email"
                                      class="mt-1 block w-full"
                                      :value="old('email', $user->email)" required />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="mt-2">
                                <p class="text-sm text-gray-200">
                                    {{ __('Your email address is unverified.') }}

                                    <button form="send-verification"
                                            class="underline text-sm text-gray-400 hover:text-gray-200">
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 font-medium text-sm text-green-400">
                                        {{ __('A new verification link has been sent.') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                        @if (session('status') === 'profile-updated')
                            <p x-data="{ show: true }"
                               x-show="show"
                               x-transition
                               x-init="setTimeout(() => show = false, 2000)"
                               class="text-sm text-gray-400">Saved.</p>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Profile Picture --}}
            <section>
                <header>
                    <h2 class="text-lg font-medium text-gray-100">
                        {{ __('Profile Picture') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-400">
                        {{ __("Update your account's profile picture.") }}
                    </p>
                </header>

                <form method="post" action="{{ route('profile.update-avatar') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <x-input-label for="avatar" :value="__('Profile Picture')" />
                        <input id="avatar" name="avatar" type="file" class="mt-1 block w-full" />
                        <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button>{{ __('Save') }}</x-primary-button>
                        @if (session('status') === 'profile-picture-updated')
                            <p x-data="{ show: true }"
                               x-show="show"
                               x-transition
                               x-init="setTimeout(() => show = false, 2000)"
                               class="text-sm text-gray-400">Saved.</p>
                        @endif
                    </div>
                </form>
            </section>

            {{-- Update Password (Jetstream’s default) --}}
            @include('profile.partials.update-password-form')

            {{-- Delete Account --}}
            <section class="space-y-6">
                <header>
                    <h2 class="text-lg font-medium text-gray-100">
                        {{ __('Delete Account') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-400">
                        {{ __('Once deleted, all resources/data will be permanently lost.') }}
                    </p>
                </header>

                <x-danger-button
                    x-data
                    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
                    {{ __('Delete Account') }}
                </x-danger-button>

                <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
                    <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                        @csrf
                        @method('delete')

                        <h2 class="text-lg font-medium text-gray-100">
                            {{ __('Are you sure?') }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-400">
                            {{ __('Please enter your password to confirm deletion.') }}
                        </p>

                        <div class="mt-6">
                            <x-input-label for="password" value="Password" class="sr-only" />
                            <x-text-input id="password" name="password" type="password"
                                          class="mt-1 block w-3/4" placeholder="Password" />
                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                        </div>

                        <div class="mt-6 flex justify-end">
                            <x-secondary-button x-on:click="$dispatch('close')">
                                {{ __('Cancel') }}
                            </x-secondary-button>
                            <x-danger-button class="ms-3">
                                {{ __('Delete Account') }}
                            </x-danger-button>
                        </div>
                    </form>
                </x-modal>
            </section>

        </div>
    </div>
</x-app-layout>
