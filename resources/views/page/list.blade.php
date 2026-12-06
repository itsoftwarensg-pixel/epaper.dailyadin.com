<x-app-layout>
	@section('title', 'Pages | ePaper')
	
	<div class="py-4">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-4">
			<div class="relative flex flex-col w-full h-full text-gray-700 bg-white shadow-md rounded-xl bg-clip-border">
				<div class="flex justify-between items-center py-4 px-6 border-b pb-2">
					<h2 class="font-black text-xl">{{ __('Adding Pages for ' . Carbon\Carbon::parse($paper->date)->format('j F, Y')) }}</h2>
					
					<a href="{{route('pages.restoreView', ['id'=>$paper->id])}}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-green-900/20">
						<svg class="size-6 group-hover:fill-green-700" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
							<path fill="none" d="M0 0h24v24H0V0z"></path>
							<path d="M13 3a9 9 0 0 0-9 9H1l4 3.99L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.25 2.52.77-1.28-3.52-2.09V8z"></path>
						</svg>
					</a>
				</div>
				
				<form action="{{route('pages.store')}}" method="post" class="space-6 p-6" enctype="multipart/form-data">
					@csrf
					
					<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
						<div class="col-span-1">
							<x-input-label for="attachment_path" :required="true" :value="__('Attachment [width: 3500px]')"/>
							<x-text-input id="attachment_path" name="attachment_path" type="file" accept="image/jpeg"
							              class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"
							              required/>
							<x-input-error :messages="$errors->get('attachment_path')" class="mt-2"/>
						</div>
						<div class="col-span-1">
							<x-input-label for="category_id" :required="true" :value="__('Category')"/>
							
							<x-select name="category_id" id="category_id" class="block w-fit min-w-64 mt-2" required>
								@foreach($categories as $category)
									<option value="{{ $category->id }}">{{ $category->name }}</option>
								@endforeach
							</x-select>
							
							<x-input-error :messages="$errors->get('category_id')" class="mt-2"/>
						</div>
						<div class="col-span-1 hidden">
							<x-input-label for="paper_id" :required="true" :value="__('Paper Name')"/>
							<x-text-input value="{{$paper->id}}" id="paper_id" name="paper_id" type="text" class="block w-full mt-2" required/>
							<x-input-error :messages="$errors->get('paper_id')" class="mt-2"/>
						</div>
						
						<div class="col-span-1 flex {{ $errors->get('attachment_path') || $errors->get('category_id') ? 'items-center' : 'items-end'}}">
							<div class="flex items-center gap-4">
								<x-primary-button class="py-3.5 px-10" type="submit">{{ __('Save') }}</x-primary-button>
								
								@if (session('status') === 'page-added')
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
		
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div
				class="relative flex flex-col w-full h-full text-gray-700 bg-white shadow-md rounded-xl bg-clip-border">
				
				<div class="p-6 overflow-x-auto">
					<div class="mb-6">
						<table class="w-full mt-4 text-left table-auto min-w-max">
							<thead>
								<tr>
									<th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
										<p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
											Attachment
											<svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
												<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
											</svg>
										</p>
									</th>
									<th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
										<p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
											Category
											<svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
												<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
											</svg>
										</p>
									</th>
									<th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
										<p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
											Status
											<svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
												<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
											</svg>
										</p>
									</th>
									
									<th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
										<p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
										</p>
									</th>
								</tr>
							</thead>
							<tbody>
								@foreach($pages as $page)
									<tr>
										<td class="p-4 border-b border-blue-gray-50">
											<div class="flex items-center gap-3">
												<div class="flex flex-col">
													<img class="w-20" src="{{route('resize', ['source' => $page->attachment_path, 'width'=>120])}}" alt="{{$page->category->name}}"/>
												</div>
											</div>
										</td>
										<td class="p-4 border-b border-blue-gray-50">
											<div class="flex items-center gap-3">
												<div class="flex flex-col">
													<p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
														{{$page->category->name}}
													</p>
												</div>
											</div>
										</td>
										<td class="p-4 border-b border-blue-gray-50 hidden md:table-cell">
											<div class="w-fit px-3 py-1 font-sans text-sm uppercase rounded-md select-none whitespace-nowrap {{ $page->status === 1 ? 'bg-green-500/20 text-green-900' : 'bg-red-500/20 text-red-900' }}">
												<span>{{ $page->status === 1 ? 'active' : 'inactive' }}</span>
											</div>
										</td>
										<td class="p-4 border-b border-blue-gray-50">
											<div class="flex justify-end items-center divide-x">
												<div class="px-2">
													<a href="{{route('pages.edit', $page->id)}}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-gray-900/10 active:bg-gray-900/20">
														<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-4">
															<path
																d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z">
															</path>
														</svg>
													</a>
												</div>
												
												{{--<div class="px-2">
													<button class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-red-900/10 active:bg-red-900/20"
													        x-data=""
													        x-on:click.prevent="$dispatch('open-modal', {'name': 'confirm-page-deletion', 'value': '{{ $page->id }}'})">
														<svg class="size-4" stroke="currentColor" fill="red" stroke-width="0" viewBox="0 0 24 24">
															<path fill="none" d="M0 0h24v24H0V0z"></path>
															<path d="M16 9v10H8V9h8m-1.5-6h-5l-1 1H5v2h14V4h-3.5l-1-1zM18 7H6v12c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7z"></path>
														</svg>
													</button>
												</div>--}}
												
												<div class="px-2">
													<a href="{{route('mappings.index', ['page_id=' . $page->id])}}" target="_blank"
													   class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-gray-900/10 active:bg-gray-900/20">
														<svg class="size-6" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256">
															<path d="M152,40a8,8,0,0,1-8,8H112a8,8,0,0,1,0-16h32A8,8,0,0,1,152,40Zm-8,168H112a8,8,0,0,0,0,16h32a8,8,0,0,0,0-16ZM208,48V72a8,8,0,0,0,16,0V48a16,16,0,0,0-16-16H184a8,8,0,0,0,0,16Zm8,56a8,8,0,0,0-8,8v32a8,8,0,0,0,16,0V112A8,8,0,0,0,216,104ZM40,152a8,8,0,0,0,8-8V112a8,8,0,0,0-16,0v32A8,8,0,0,0,40,152Zm32,56H48V184a8,8,0,0,0-16,0v24a16,16,0,0,0,16,16H72a8,8,0,0,0,0-16ZM72,32H48A16,16,0,0,0,32,48V72a8,8,0,0,0,16,0V48H72a8,8,0,0,0,0-16ZM240,208H224V192a8,8,0,0,0-16,0v16H192a8,8,0,0,0,0,16h16v16a8,8,0,0,0,16,0V224h16a8,8,0,0,0,0-16Z"></path>
														</svg>
													</a>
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
	
	<x-modal name="confirm-page-deletion" focusable>
		<div x-data="{ key: '', value: '' }"
		     x-on:open-modal.window="if ($event.detail.name === 'confirm-page-deletion') { key = $event.detail.key; value = $event.detail.value }">
			
			<form method="POST" :action="'{{ url('pages') }}/' + value" class="p-6">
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
