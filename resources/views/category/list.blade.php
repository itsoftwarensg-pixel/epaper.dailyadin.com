<x-app-layout>
	@section('title', 'Categories | ePaper')
	
	@section('top-scripts')
		<script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/sort@3.x.x/dist/cdn.min.js"></script>
		<script>
            function sortData() {
                return {
                    handle: (_item, _position) => {
                        let orders = Array.from(document.querySelectorAll('tbody > tr')).map((el) => el.getAttribute('x-sort:item'));

                        fetch('categories/update-orders', {
                            method: 'post',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{csrf_token()}}'
                            },
                            body: JSON.stringify({orders: orders})
                        }).then(response => {
                            return response.json();
                        }).then(data => {
                            if (data.success) {
                                orders.forEach((id, index) => {
                                    let orderElement = document.getElementById('order-' + id);
                                    if (orderElement) {
                                        orderElement.textContent = index + 1;
                                    }
                                });
                            }
                        }).catch(error => {
                            console.error('Error:', error);
                        });
                    }
                }
            }
		</script>
	@endsection
	
	<x-slot name="header" :sticky="true">
		<div class="flex items-center justify-between gap-8">
			<h2 class="font-semibold text-xl text-gray-800 leading-tight">
				{{ __('Categories') }}
			</h2>
			
			<div class="flex justify-end items-center divide-x">
				<div class="px-2">
					<a href="{{route('categories.restoreView')}}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-green-900/20">
						<svg class="size-6 group-hover:fill-green-700" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
							<path fill="none" d="M0 0h24v24H0V0z"></path>
							<path d="M13 3a9 9 0 0 0-9 9H1l4 3.99L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.25 2.52.77-1.28-3.52-2.09V8z"></path>
						</svg>
					</a>
				</div>
				
				<div class="px-2">
					<a
						class="flex select-none items-center gap-3 rounded-lg bg-gray-900 py-2 px-4 text-center align-middle font-sans text-xs font-bold uppercase text-white shadow-md shadow-gray-900/10 transition-all hover:shadow-lg hover:shadow-gray-900/20 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
						href="{{route('categories.create')}}">
						<svg stroke="currentColor"
						     fill="currentColor"
						     stroke-width="0"
						     viewBox="0 0 24 24"
						     class="size-4 text-white"
						     xmlns="http://www.w3.org/2000/svg">
							<path
								d="M10 3H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1zM9 9H5V5h4v4zm11-6h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1zm-1 6h-4V5h4v4zm-9 4H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1zm-1 6H5v-4h4v4zm8-6c-2.206 0-4 1.794-4 4s1.794 4 4 4 4-1.794 4-4-1.794-4-4-4zm0 6c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2z"></path>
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
						<table class="w-full mt-4 text-left table-auto min-w-max" x-data="sortData()">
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
											Name
											<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
												<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
											</svg>
										</p>
									</th>
									<th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50">
										<p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
											Bn Name
											<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true" class="w-4 h-4">
												<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9"></path>
											</svg>
										</p>
									</th>
									<th class="p-4 transition-colors cursor-pointer border-y border-blue-gray-100 bg-blue-gray-50/50 hover:bg-blue-gray-50 hidden md:table-cell">
										<p class="flex items-center justify-between gap-2 font-sans text-md antialiased font-normal leading-none text-blue-gray-900 opacity-70">
											Status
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
							<tbody x-sort="handle">
								@foreach($categories as $category)
									<tr class="select-none" x-sort:item="{{$category->id}}">
										<td x-sort:handle class="max-w-5 p-4 border-b border-blue-gray-50 group hover:cursor-pointer">
											<div class="flex flex-row">
												<svg class="w-6 h-6 mr-2 text-gray-500 hidden group-hover:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
												</svg>
												
												<p id="order-{{$category->id}}" class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
													{{ $loop->index + 1 }}
												</p>
											</div>
										</td>
										<td class="p-4 border-b border-blue-gray-50">
											<p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
												{{ $category->name }}
											</p>
										</td>
										<td class="p-4 border-b border-blue-gray-50">
											<p class="block font-sans text-md antialiased font-normal leading-normal text-blue-gray-900">
												{{ $category->bn_name }}
											</p>
										</td>
										<td class="p-4 border-b border-blue-gray-50 hidden md:table-cell">
											<div class="w-fit px-3 py-1 font-sans text-sm uppercase rounded-md select-none whitespace-nowrap {{ $category->status === 1 ? 'bg-green-500/20 text-green-900' : 'bg-red-500/20 text-red-900' }}">
												<span>{{ $category->status === 1 ? 'active' : 'inactive' }}</span>
											</div>
										</td>
										<td class="p-4 border-b border-blue-gray-50">
											<div class="flex justify-end items-center divide-x">
												<div class="px-2">
													<a href="{{ route('categories.edit', $category->id) }}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-gray-900/10 active:bg-gray-900/20">
														<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-4">
															<path d="M21.731 2.269a2.625 2.625 0 00-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 000-3.712zM19.513 8.199l-3.712-3.712-12.15 12.15a5.25 5.25 0 00-1.32 2.214l-.8 2.685a.75.75 0 00.933.933l2.685-.8a5.25 5.25 0 002.214-1.32L19.513 8.2z"></path>
														</svg>
													</a>
												</div>
												
												<div class="px-2">
													<button class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-red-900/10 active:bg-red-900/20"
													        x-data=""
													        x-on:click.prevent="$dispatch('open-modal', {'name': 'confirm-category-deletion', 'key': '{{ $category->name }}', 'value': '{{ $category->id }}'})">
														<svg class="size-4" stroke="currentColor" fill="red" stroke-width="0" viewBox="0 0 24 24">
															<path fill="none" d="M0 0h24v24H0V0z"></path>
															<path d="M16 9v10H8V9h8m-1.5-6h-5l-1 1H5v2h14V4h-3.5l-1-1zM18 7H6v12c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7z"></path>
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
	
	<x-modal name="confirm-category-deletion" focusable>
		<div x-data="{ key: '', value: '' }"
		     x-on:open-modal.window="if ($event.detail.name === 'confirm-category-deletion') { key = $event.detail.key; value = $event.detail.value }">
			
			<form method="POST" :action="'{{ url('categories') }}/' + value" class="p-6">
				@csrf
				@method('DELETE')
				
				<h2 class="text-lg font-medium text-gray-900 mb-10">
					{{ __('Are you sure you want to delete') }}
					<span class="italic font-bold text-red-900" x-text="key"></span>?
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
