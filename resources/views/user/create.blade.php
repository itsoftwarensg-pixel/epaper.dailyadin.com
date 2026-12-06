@section('title', 'Create User | ePaper')

<x-app-layout>
    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl bg-clip-border">
                <div class="p-6">
                    <div class="mb-6">
                        <section>
                            <header>
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Create User') }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('Create a new user.') }}
                                </p>
                            </header>

                            <form class="mt-6 space-y-6" method="post" action="{{route('users.store')}}">
                                @csrf

                                <div>
                                    <x-input-label for="name" :value="__('Name')"/>
                                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', '')" required autofocus autocomplete="name"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('name')"/>
                                </div>

                                <div>
                                    <x-input-label for="email" :value="__('Email')"/>
                                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', '')" required autocomplete="username"/>
                                    <x-input-error class="mt-2" :messages="$errors->get('email')"/>
                                </div>

                                <div>
                                    <x-input-label for="password" :value="__('New Password')"/>
                                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password"/>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2"/>
                                </div>

                                <div>
                                    <x-input-label for="password_confirmation" :value="__('Confirm Password')"/>
                                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password"/>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2"/>
                                </div>

                                <div>
                                    <x-input-label for="status" :value="__('User Type')"/>
                                    <div
                                        class="relative flex w-full max-w-[24rem] flex-col rounded-xl bg-white bg-clip-border text-gray-700">
                                        <nav
                                            class="flex flex-row gap-1 font-sans text-base font-normal text-blue-gray-700">
                                            <div role="button"
                                                 class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none text-start hover:bg-blue-gray-50 hover:bg-opacity-80 hover:text-blue-gray-900 focus:bg-blue-gray-50 focus:bg-opacity-80 focus:text-blue-gray-900 active:bg-blue-gray-50 active:bg-opacity-80 active:text-blue-gray-900">
                                                <label class="flex items-center w-full py-2 cursor-pointer">
						                            <span class="flex w-fit">
                                                        <span class="grid mr-3 place-items-center">
                                                            <span class="inline-flex items-center">
                                                                <label class="relative flex items-center p-0 rounded-full cursor-pointer">
                                                                    <input name="role_type" id="type-admin" type="radio" value="1" {{old('role_type', 1) == 1 ? 'checked' : ''}} class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
                                                                    <span class="absolute text-gray-900 transition-opacity opacity-0 pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 peer-checked:opacity-100">
                                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor">
                                                                            <circle data-name="ellipse" cx="8" cy="8" r="8">
                                                                          </circle>
                                                                        </svg>
                                                                    </span>
                                                                </label>
                                                            </span>
                                                        </span>
                                                        <span class="block font-sans text-base antialiased font-medium leading-relaxed text-blue-gray-400">
                                                            Admin
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>

                                            <div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none text-start hover:bg-blue-gray-50 hover:bg-opacity-80 hover:text-blue-gray-900 focus:bg-blue-gray-50 focus:bg-opacity-80 focus:text-blue-gray-900 active:bg-blue-gray-50 active:bg-opacity-80 active:text-blue-gray-900">
                                                <label class="flex items-center w-full py-2 cursor-pointer">
						                            <span class="flex w-fit">
                                                        <span class="grid mr-3 place-items-center">
                                                            <span class="inline-flex items-center">
                                                                <label class="relative flex items-center p-0 rounded-full cursor-pointer">
                                                                    <input name="role_type" id="type-editor" type="radio" value="2" {{old('role_type') == 2 ? 'checked' : ''}} class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
                                                                    <span class="absolute text-gray-900 transition-opacity opacity-0 pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 peer-checked:opacity-100">
                                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor">
                                                                          <circle data-name="ellipse" cx="8" cy="8" r="8"></circle>
                                                                        </svg>
                                                                    </span>
                                                                </label>
                                                            </span>
                                                        </span>
                                                        <span class="block font-sans text-base antialiased font-medium leading-relaxed text-blue-gray-400">
                                                            Editor
                                                        </span>
                                                    </span>
                                                </label>
                                            </div>
                                        </nav>
                                    </div>
                                    <x-input-error :messages="$errors->get('status')" class="mt-2"/>
                                </div>

                                <div class="flex items-center gap-4">
                                    <x-primary-button type="submit">{{ __('Save') }}</x-primary-button>
                                </div>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
