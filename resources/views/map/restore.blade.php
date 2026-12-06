<x-app-layout>
    @section('title', 'Restore Papers | ePaper')

    <x-slot name="header">
        <div class="gap-8">
            <div class="flex items-center gap-2">
                <a href="{{route('mappings.index', ['page_id' => request()->input('page_id')])}}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-green-900/20">
                    <svg class="size-6" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512">
                        <path d="M427 234.625H167.296l119.702-119.702L256 85 85 256l171 171 29.922-29.924-118.626-119.701H427v-42.75z"></path>
                    </svg>
                </a>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Restore Map') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="py-4">
        @if (session('success'))
            <x-alerts>{{ session('success') }}</x-alerts>
        @endif

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl bg-clip-border">
                <div class="p-6 overflow-x-auto">
                    <div class="mb-6">
                        <table class="w-full mt-4 text-left table-auto min-w-max">
                            <thead>
                                <tr>
                                    <th class="max-w-5 p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
                                        <p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                            ID
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
                                            </svg>
                                        </p>
                                    </th>
                                    <th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
                                        <p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                            Preview
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
                                            </svg>
                                        </p>
                                    </th>
                                    <th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
                                        <p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                            Deleted at
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
                                            </svg>
                                        </p>
                                    </th>
                                    <th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
                                        <p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70"></p>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maps as $map)
                                    <tr class="select-none">
                                        <td class="max-w-5 p-4 border-b border-blue-gray-50 group hover:cursor-pointer">
                                            <div class="flex flex-row">
                                                <svg class="w-6 h-6 mr-2 text-gray-500 hidden group-hover:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                                                </svg>

                                                <p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
                                                    {{ $map->id }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="p-4 border-b border-blue-gray-50">
                                            <img src="{{cropped_media_path($map->cropped_path)}}" alt="" class="max-w-24">
                                        </td>
                                        <td class="p-4 border-b border-blue-gray-50">
                                            <p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
                                                {{ $map->deleted_at }}
                                            </p>
                                        </td>
                                        <td class="px-4 border-b border-blue-gray-50">
                                            <div class="flex justify-end items-center divide-x">
                                                <div class="px-2">
                                                    <button class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-red-900/20"
                                                            x-data=""
                                                            x-on:click.prevent="$dispatch('open-modal', {'name': 'confirm-restore-paper', 'key': '{{ $map->date }}', 'value': '{{ $map->id }}'})">
                                                        <svg class="size-6 group-hover:fill-green-700" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
                                                            <path fill="none" d="M0 0h24v24H0V0z"></path>
                                                            <path d="M13 3a9 9 0 0 0-9 9H1l4 3.99L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.25 2.52.77-1.28-3.52-2.09V8z"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="confirm-restore-paper" focusable>
        <form method="post" :action="'{{ route('mappings.restore', 'PLACEHOLDER') }}'.replace('PLACEHOLDER', value)" class="p-6">
            @csrf

            <h2 class="text-lg font-medium text-gray-900 mb-10">
                {{ __('Are you sure you want to restore') }}
                <span class="italic font-bold text-green-800" x-text="key"></span>?
            </h2>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Restore') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</x-app-layout>
