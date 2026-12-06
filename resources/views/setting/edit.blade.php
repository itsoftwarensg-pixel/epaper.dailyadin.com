@section('title', 'Settings | ePaper')

<x-app-layout>
    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="p-4 mb-6 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-2xl">
                        <section>
                            <header class="flex gap-8 items-center">
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Basic Settings') }}
                                </h2>
                                
                                @if (session('status') === 'settings-updated')
                                    <p x-data="{ show: true }" x-show="show"
                                       x-transition x-init="setTimeout(() => show = false, 2000)"
                                       class="text-sm text-gray-600"
                                    >{{ __('Saved.') }}</p>
                                @endif
                            </header>

                            <div class="mt-6 space-y-6">
                                <div>
                                    <x-input-label for="site_name" :value="__('Site Name')" :required="true"/>
                                    <x-text-input id="site_name" name="site_name" type="text" class="mt-1 block w-full" value="{{$settings['site_name']}}" required/>
                                </div>

                                <div>
                                    <x-input-label for="site_description" :value="__('Site Description')"/>
                                    <x-text-area id="site_description" name="site_description" class="mt-1 block w-full">{{$settings['site_description']}}</x-text-area>
                                </div>

                                <div>
                                    <div class="flex flex-col gap-4 md:flex-row-reverse md:justify-end md:items-center">
                                        @if(!empty($settings['logo']))
                                            <div class="border p-4 flex justify-center items-center flex-col">
                                                <p class="mb-4">Logo Preview</p>
                                                <img class="h-12" src="{{common_media_path($settings['logo'])}}" alt="">
                                            </div>
                                        @endif

                                        <div class="w-1/2">
                                            <x-input-label for="logo" :value="__('Logo')"/>
                                            <x-text-input id="logo" name="logo" type="file" accept="image/jpeg,image/png"
                                                          class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"/>
                                            <x-input-error :messages="$errors->get('logo')" class="mt-2"/>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <div class="flex flex-col gap-4 md:flex-row-reverse md:justify-end md:items-center">
                                        @if(!empty($settings['watermark']))
                                            <div class="border p-4 flex justify-center items-center flex-col">
                                                <p class="mb-4">Watermark Preview</p>
                                                <img class="h-12" src="{{common_media_path($settings['watermark'])}}" alt="">
                                            </div>
                                        @endif
                                        
                                        <div class="w-1/2">
                                            <x-input-label for="watermark" :value="__('Watermark')"/>
                                            <x-text-input id="watermark" name="watermark" type="file" accept="image/jpeg,image/png"
                                                          class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"/>
                                            <x-input-error :messages="$errors->get('watermark')" class="mt-2"/>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex flex-col gap-4 md:flex-row-reverse md:justify-end md:items-center">
                                        @if(!empty($settings['favicon']))
                                            <div class="border p-4 flex justify-center items-center flex-col">
                                                <p class="mb-4">Favicon Preview</p>
                                                <img class="h-12" src="{{common_media_path($settings['favicon'])}}" alt="">
                                            </div>
                                        @endif

                                        <div class="w-1/2">
                                            <x-input-label for="logo" :value="__('Favicon')"/>
                                            <x-text-input id="favicon" name="favicon" type="file" accept="image/jpeg,image/png"
                                                          class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"/>
                                            <x-input-error :messages="$errors->get('favicon')" class="mt-2"/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="p-4 mb-6 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-2xl">
                        <section>
                            <header>
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Service Settings') }}
                                </h2>
                            </header>

                            <div class="mt-6 space-y-6">
                                <div>
                                    <x-input-label for="ga4_id" :value="__('Google Analytics 4 ID')"/>
                                    <x-text-input id="ga4_id" name="ga4_id" type="text" class="mt-1 block w-full" value="{{$settings['ga4_id']}}"/>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="p-4 mb-6 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-2xl">
                        <section>
                            <header>
                                <h2 class="text-lg font-medium text-gray-900">
                                    {{ __('Social Settings') }}
                                </h2>
                            </header>

                            <div class="mt-6 space-y-6">
                                <div>
                                    <x-input-label for="meta_title" :value="__('Meta Title')"/>
                                    <x-text-input id="meta_title" name="meta_title" type="text" class="mt-1 block w-full" value="{{$settings['meta_title']}}"/>
                                </div>

                                <div>
                                    <x-input-label for="meta_description" :value="__('Meta Description')"/>
                                    <x-text-area id="meta_description" name="meta_description" class="mt-1 block w-full">{{$settings['meta_description']}}</x-text-area>
                                </div>

                                <div>
                                    <x-input-label for="meta_keywords" :value="__('Meta Keywords')"/>
                                    <x-text-area id="meta_keywords" name="meta_keywords" class="mt-1 block w-full">{{$settings['meta_keywords']}}</x-text-area>
                                </div>

                                <div>
                                    <div class="flex flex-col gap-4 md:flex-row-reverse md:justify-end md:items-center">
                                        @if(!empty($settings['og_image']))
                                            <div class="border p-4 flex justify-center items-center flex-col">
                                                <p class="mb-4">Logo Preview</p>
                                                <img class="h-36" src="{{common_media_path($settings['og_image'])}}" alt="">
                                            </div>
                                        @endif

                                        <div class="w-1/2">
                                            <x-input-label for="og_image" :value="__('Social Share Image')"/>
                                            <x-text-input id="og_image" name="og_image" type="file" accept="image/jpeg,image/png"
                                                          class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"/>
                                            <x-input-error :messages="$errors->get('og_image')" class="mt-2"/>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <x-input-label for="facebook_link" :value="__('Facebook Link')"/>
                                    <x-text-input id="facebook_link" name="facebook_link" type="text" class="mt-1 block w-full" value="{{$settings['facebook_link']}}"/>
                                </div>
                                
                                <div>
                                    <x-input-label for="twitter_link" :value="__('Twitter Link')"/>
                                    <x-text-input id="twitter_link" name="twitter_link" type="text" class="mt-1 block w-full" value="{{$settings['twitter_link']}}"/>
                                </div>
                                
                                <div>
                                    <x-input-label for="youtube_link" :value="__('Youtube Link')"/>
                                    <x-text-input id="youtube_link" name="youtube_link" type="text" class="mt-1 block w-full" value="{{$settings['youtube_link']}}"/>
                                </div>
                                
                                <div>
                                    <x-input-label for="instagram_link" :value="__('Instagram Link')"/>
                                    <x-text-input id="instagram_link" name="instagram_link" type="text" class="mt-1 block w-full" value="{{$settings['instagram_link']}}"/>
                                </div>
                                
                                <div>
                                    <x-input-label for="rss_link" :value="__('RSS Link')"/>
                                    <x-text-input id="rss_link" name="rss_link" type="text" class="mt-1 block w-full" value="{{$settings['rss_link']}}"/>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-2xl">
                        <div class="flex items-center gap-4">
                            <x-primary-button class="w-36 justify-center">{{ __('Save') }}</x-primary-button>

                            @if (session('status') === 'settings-updated')
                                <p x-data="{ show: true }" x-show="show"
                                   x-transition x-init="setTimeout(() => show = false, 2000)"
                                   class="text-sm text-gray-600"
                                >{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
