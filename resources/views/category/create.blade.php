@section('title', 'Create Category | ePaper')

<x-app-layout>
    @section('top-scripts')
        <script>
            function formHandler() {
                return {
                    name: '{{ old('name', '') }}',
                    alias: '{{ old('alias', '') }}',
                    generateAlias() {
                        this.alias = this.name
                            .toLowerCase()
                            .replace(/[^a-z0-9\s-]/g, '')
                            .replace(/\s+/g, '-')
                            .replace(/-+/g, '-');
                    },
                    init() {
                        if (this.alias === '') {
                            this.generateAlias();
                        }
                    }
                }
            }
        </script>
    @endsection

    <div class="py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl bg-clip-border">
                <div class="p-6">
                    <div class="mb-6">
                        <section>
                            <header>
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Create Category') }}
                                </h2>

                                <p class="mt-1 text-sm text-gray-600">
                                    {{ __('Create a new category.') }}
                                </p>
                            </header>

                            <form class="mt-6 space-y-6" method="post" action="{{route('categories.store')}}"
                                  x-data="formHandler()">
                                @csrf

                                <div>
                                    <x-input-label for="name" :required="true" :value="__('Category Name')"/>
                                    <x-text-input class="block w-full mt-2" id="name" required name="name" type="text" :value="old('name')" x-model="name" @input="generateAlias"/>
                                    <x-input-error :messages="$errors->get('name')" class="mt-2"/>
                                </div>

                                <div>
                                    <x-input-label for="bn_name" :required="true" :value="__('Bangla Name')"/>
                                    <x-text-input class="block w-full mt-2" id="bn_name" name="bn_name" type="text" :value="old('bn_name')" required/>
                                    <x-input-error :messages="$errors->get('bn_name')" class="mt-2"/>
                                </div>

                                <div>
                                    <x-input-label for="alias" :value="__('Category Alias/Slug')"/>
                                    <x-text-input class="block w-full mt-2" id="alias" name="alias" :value="old('alias')" type="text" x-model="alias"/>
                                    <x-input-error :messages="$errors->get('alias')" class="mt-2"/>
                                </div>

                                <div>
                                    <x-input-label for="status" :value="__('Active Status')"/>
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
                                                                    <input name="status" id="status-active" type="radio" value="1" {{old('status', 1) === 1 ? 'checked' : ''}} class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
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
                                                            Active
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
                                                                    <input name="status" id="status-inactive" type="radio" value="2" {{old('status') === 2 ? 'checked' : ''}} class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
                                                                    <span class="absolute text-gray-900 transition-opacity opacity-0 pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 peer-checked:opacity-100">
                                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor">
                                                                          <circle data-name="ellipse" cx="8" cy="8" r="8"></circle>
                                                                        </svg>
                                                                    </span>
                                                                </label>
                                                            </span>
                                                        </span>
                                                        <span class="block font-sans text-base antialiased font-medium leading-relaxed text-blue-gray-400">
                                                            Inactive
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
