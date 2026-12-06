@section('title', 'Edit Paper | ePaper')

<x-app-layout>
	<div class="py-4">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="bg-white shadow-md rounded-xl bg-clip-border">
				<div class="p-6">
					<div class="mb-6">
						<section>
							<header>
								<h2 class="text-lg font-medium text-gray-900">
									{{ __('Update Page') }}
								</h2>
							</header>
							
							<form class="mt-6 space-y-6" method="post" action="{{route('pages.update', $page->id)}}" enctype="multipart/form-data">
								@csrf
								@method('patch')
								
								<div class="hidden">
									<x-input-label for="paper_id" :required="true" :value="__('Paper ID')"/>
									<x-text-input hidden class="block w-fit min-w-64 mt-2" id="paper_id" required name="paper_id" type="number" :value="$page->paper_id"/>
									<x-input-error :messages="$errors->get('paper_id')" class="mt-2"/>
								</div>
								
								<div>
									<div class="flex flex-col gap-4 md:flex-row-reverse md:justify-end md:items-center">
										<div class="border px-4 py-2 flex justify-center items-center flex-col">
											<a class="flex items-center gap-2" target="_blank"
											   href="{{page_media_path($page->attachment_path)}}">
												<span>Open Preview</span>
												<svg class="size-4" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
													<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
													<polyline points="15 3 21 3 21 9"></polyline>
													<line x1="10" x2="21" y1="14" y2="3"></line>
												</svg>
											</a>
										</div>
										
										<div class="w-1/2">
											<x-input-label for="attachment_path" :value="__('Page Attachment')"/>
											<x-text-input id="attachment_path" name="attachment_path" type="file" accept="image/jpeg"
											              class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"/>
											<x-input-error :messages="$errors->get('attachment_path')" class="mt-2"/>
										</div>
									</div>
								</div>
								
								<div>
									<x-input-label for="category_id" :required="true" :value="__('Category')"/>
									<x-select name="category_id" id="category_id" class="block !w-fit min-w-64 mt-2" required>
										@foreach($categories as $category)
											<option value="{{ $category->id }}" {{ $category->id == old('category_id', $page->category_id) ? 'selected' : '' }}>{{ $category->name }}</option>
										@endforeach
									</x-select>
									<x-input-error :messages="$errors->get('category_id')" class="mt-2"/>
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
                                                                    <input name="status" id="status-active" type="radio" value="1" {{old('status', $page->status) == 1 ? 'checked' : ''}} class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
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
                                                    </span> </label>
											</div>
											
											<div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none text-start hover:bg-blue-gray-50 hover:bg-opacity-80 hover:text-blue-gray-900 focus:bg-blue-gray-50 focus:bg-opacity-80 focus:text-blue-gray-900 active:bg-blue-gray-50 active:bg-opacity-80 active:text-blue-gray-900">
												<label class="flex items-center w-full py-2 cursor-pointer">
						                            <span class="flex w-fit">
                                                        <span class="grid mr-3 place-items-center">
                                                            <span class="inline-flex items-center">
                                                                <label class="relative flex items-center p-0 rounded-full cursor-pointer">
                                                                    <input name="status" id="status-inactive" type="radio" value="2" {{old('status', $page->status) == 2 ? 'checked' : ''}} class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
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
                                                    </span> </label>
											</div>
										</nav>
									</div>
									<x-input-error :messages="$errors->get('status')" class="mt-2"/>
								</div>
								
								<div class="flex items-center gap-4">
									<x-primary-button type="submit">{{ __('Update') }}</x-primary-button>
								</div>
							</form>
						</section>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>
