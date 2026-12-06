<x-app-layout>
    @section('title', 'Papers | ePaper')

    <x-slot name="header" :sticky="true">
        <div class="flex items-center justify-between gap-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Papers') }}
            </h2>

            <div class="flex justify-end items-center divide-x">
                <div class="px-2">
                    <a href="{{route('papers.clearCache')}}" title="Cache Clear" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all bg-zinc-100 hover:bg-zinc-700/20">
                        <svg class="size-6 group-hover:fill-zinc-800" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
                            <path fill="none" d="M0 0h24v24H0z"></path>
                            <path d="m19 8-4 4h3c0 3.31-2.69 6-6 6a5.87 5.87 0 0 1-2.8-.7l-1.46 1.46A7.93 7.93 0 0 0 12 20c4.42 0 8-3.58 8-8h3l-4-4zM6 12c0-3.31 2.69-6 6-6 1.01 0 1.97.25 2.8.7l1.46-1.46A7.93 7.93 0 0 0 12 4c-4.42 0-8 3.58-8 8H1l4 4 4-4H6z"></path>
                        </svg>
                    </a>
                </div>

                <div class="px-2">
                    <a href="{{route('papers.restoreView')}}" title="Restore" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-green-900/20">
                        <svg class="size-6 group-hover:fill-green-700" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
                            <path fill="none" d="M0 0h24v24H0V0z"></path>
                            <path d="M13 3a9 9 0 0 0-9 9H1l4 3.99L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.25 2.52.77-1.28-3.52-2.09V8z"></path>
                        </svg>
                    </a>
                </div>

                <div class="px-2">
                    <a class="flex select-none items-center gap-3 rounded-lg bg-gray-900 py-2 px-4 text-center align-middle font-sans text-xs font-bold uppercase text-white shadow-md shadow-gray-900/10 transition-all hover:shadow-lg hover:shadow-gray-900/20 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
                       href="{{route('papers.create')}}">
                        <svg class="size-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z"/>
                        </svg>
                        Create
                    </a>
                </div>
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
                                            Date
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
                                            </svg>
                                        </p>
                                    </th>
                                    <th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
                                        <p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                            Edition
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
                                            </svg>
                                        </p>
                                    </th>
                                    <th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50 hidden md:table-cell">
                                        <p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
                                            Published Status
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
                                @foreach($papers as $paper)
                                    <tr class="select-none">
                                        <td class="max-w-5 p-4 border-b border-blue-gray-50">
                                            <div class="flex flex-row">
                                                <p id="order-{{$paper->id}}" class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
                                                    {{ $paper->id }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="p-4 border-b border-blue-gray-50">
                                            <p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
                                                {{ $paper->date }}
                                            </p>
                                        </td>
                                        <td class="p-4 border-b border-blue-gray-50">
                                            <p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
                                                {{ $paper->edition->name }}
                                            </p>
                                        </td>
                                        <td class="p-4 border-b border-blue-gray-50 hidden md:table-cell">
                                            <div class="w-fit px-3 py-1 font-sans text-sm uppercase rounded-md select-none whitespace-nowrap {{ $paper->is_published === 1 ? 'bg-green-500/20 text-green-900' : 'bg-red-500/20 text-red-900' }}">
                                                <span>{{ $paper->is_published === 1 ? 'published' : 'unpublished' }}</span>
                                            </div>
                                        </td>
                                        <td class="p-4 border-b border-blue-gray-50">
                                            <div class="flex justify-end items-center divide-x">
                                                <div class="px-2">
                                                    <a href="{{ route('papers.edit', $paper->id) }}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-gray-900/10 active:bg-gray-900/20">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-4">
                                                            <path d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z"></path>
                                                        </svg>
                                                    </a>
                                                </div>

                                                <div class="px-2">
                                                    <button class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-red-900/10 active:bg-red-900/20"
                                                            x-data=""
                                                            x-on:click.prevent="$dispatch('open-modal', {'name': 'confirm-paper-deletion', 'key': '{{ $paper->date }}', 'value': '{{ $paper->id }}'})">
                                                        <svg class="size-4" stroke="currentColor" fill="red" stroke-width="0" viewBox="0 0 24 24">
                                                            <path fill="none" d="M0 0h24v24H0V0z"></path>
                                                            <path d="M16 9v10H8V9h8m-1.5-6h-5l-1 1H5v2h14V4h-3.5l-1-1zM18 7H6v12c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7z"></path>
                                                        </svg>
                                                    </button>
                                                </div>

                                                <div class="px-2">
                                                    <a href="{{url('/pages?id=' . $paper->id)}}"
                                                       title="Pages"
                                                       class="py-2 px-3 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-gray-900/10 active:bg-gray-900/20">
                                                        <svg class="size-5 mr-1"
                                                             stroke="currentColor"
                                                             fill="currentColor"
                                                             stroke-width="0"
                                                             viewBox="0 0 512 512"
                                                             xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M41 66.91V415.8c86.5 1 147.5 14.8 206 29.3V141.4c-45.3-30.1-90.4-58.75-206-74.49zm430 0C355.4 82.65 310.3 111.3 265 141.4v303.7c58.5-14.5 119.5-28.3 206-29.3zm-20.9 26.6l.8 66.99c-59.4 17.6-114.5 37.9-168.9 56-.4-20.9-.7-41.7-1.1-62.6 52.8-29.2 111.2-48.1 169.2-60.39zM69.01 105.3C129.8 119.4 184.1 136 226.1 150.1l.2 19c-41.6-13.9-101.3-32.3-161.35-46.3zm.12 46.6l35.97 6.5-3.2 17.8-35.97-6.5zm54.17 11.3l32.5 6.2-3.4 17.6-32.5-6.2zm53.2 10.5l49.6 9.6-3.4 17.6-49.6-9.6zm263.1 19.9l5.2 17.2-56 16.9-5.2-17.2zm-377.68 4.7C119.2 205 176 212.2 223.8 225l-4.6 17.4c-46-12.4-102.2-19.6-159.38-26.3zM357.1 216l4.8 17.4-71.7 19.8-4.8-17.4zm86.4 21l4.8 17.4-32.8 9.1-4.8-17.4zm-378.3 1.6l49.9 5.2-2 18-49.8-5.4zm76.9 9.8l82.1 12.3-2.6 17.8-82.1-12.3zm248.5 3.7l4.8 17.4L288.5 299l-4.8-17.4zm55.8 22.9l4.6 17.4L348.5 319l-4.6-17.4zm-388.06 6.4c29.84 3.1 61.96 7.5 84.46 13v111L59.2 398c-.33-38.9-.48-77.7-.86-116.6zm104.56 14.7l61.5 7.5-2.2 17.8-61.5-7.5zm161.5 11.8l4.2 17.5-37.8 9.1-4.2-17.5zm129.1 4.1l.4 82.2-78.5 10.2c-.3-23.8-.4-47.7-.7-71.5zM164 334.4l59.8 9.8-3 17.8-59.8-9.8zm271.7 1l-42.8 11.3.3 37.3 42.7-5.6zm-81.4 9.8l3.4 17.6-68.9 13.1-3.4-17.6zm-191.1 29.1l62.6 12.4-3.4 17.6-62.6-12.4zm186.6 6.8l4 17.6-62.5 13.9-4-17.6z"></path>
                                                        </svg>

                                                        Pages
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{$papers->links()}}
                </div>
            </div>
        </div>
    </div>
	
	<x-modal name="confirm-paper-deletion" focusable>
		<div x-data="{ key: '', value: '' }"
		     x-on:open-modal.window="if ($event.detail.name === 'confirm-paper-deletion') { key = $event.detail.key; value = $event.detail.value }">
			
			<form method="POST" :action="'{{ url('papers') }}/' + value" class="p-6">
				@csrf
				@method('DELETE')
				
				<h2 class="text-lg font-medium text-gray-900 mb-10">
					{{ __('Are you sure you want to delete') }}
					<span class="italic font-bold" x-text="key"></span>?
				</h2>
				
				<div class="mt-6 flex justify-end">
					<x-secondary-button x-on:click="$dispatch('close')">
						{{ __('Cancel') }}
					</x-secondary-button>
					
					<x-danger-button class="ms-3" type="submit">
						{{ __('Delete') }}
					</x-danger-button>
				</div>
			</form>
		</div>
	</x-modal>

</x-app-layout>
