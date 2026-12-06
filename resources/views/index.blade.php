@section('title', $settings['site_name'] ?? '')

<x-client-layout>
	<x-slot name="favicon">{{$settings['favicon'] ? common_media_path($settings['favicon']) :''}}</x-slot>
	<x-slot name="description">{{$settings['site_description']}}</x-slot>
	<x-slot name="meta_keywords">{{$settings['meta_keywords']}}</x-slot>
	<x-slot name="meta_title">{{$settings['meta_title']}}</x-slot>
	<x-slot name="meta_description">{{$settings['meta_description']}}</x-slot>
	<x-slot name="og_image">{{ $og_image ?? (request()->filled('id') ? route('mapView', ['id' => request('id'), 'og' => 1]) : (!empty($settings['og_image']) ? common_media_path($settings['og_image']) : '')) }}</x-slot>
	<x-slot name="og_url">{{ url()->full() }}</x-slot>
	@if($settings['ga4_id'])
		<x-slot name="ga4">{{$settings['ga4_id']}}</x-slot>
	@endif
	
	<x-slot name="header">
		<x-client-navbar :settings="$settings"/>
	</x-slot>
	
	<div class="paper-section mx-auto lg:max-w-[1300px] m-4 md:px-4 xl:px-0">
		<div class="grid grid-cols-2 lg:grid-cols-6 items-center gap-2 my-4 px-4 md:px-0 md:flex md:justify-between lg:grid print:hidden">
			<div class="col-span-1 flex items-center md:w-44">
				<x-custom-select
					:options="$editions->pluck('bn_name', 'id')->toArray()"
					name="edition"
					id="edition"
					placeholder="Choose an edition"
					:required="true"
					:value="$edition_id"
					class="w-full "
				/>
			</div>
			
			<div class="col-span-2 lg:col-span-4 lg:flex justify-center order-3 md:order-none">
				<div class="flex items-center space-x-2 select-none justify-between">
					<button disabled="" id="left-btn"
					        class="relative size-9 select-none rounded-md border border-gray-900 text-center align-middle font-sans text-xs font-medium uppercase text-gray-900 transition-all hover:opacity-75 focus:ring focus:ring-gray-300 active:opacity-[0.85] disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
					        type="button">
	                        <span class="absolute transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
	                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512"
	                                 class="size-4" xmlns="http://www.w3.org/2000/svg">
									<path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path>
								</svg>
	                        </span>
					</button>
					
					<div class="scroll-container overflow-x-auto lg:overflow-x-hidden scroll-smooth whitespace-nowrap flex flex-1 space-x-1 group" style="max-width: 600px; overflow-x: auto">
						@if(!empty($pages))
							@foreach($pages as $page)
								<div class="carousel-item flex-shrink-0 hover:bg-zinc-700 hover:text-white text-black size-[36px] rounded-md flex items-center justify-center border cursor-pointer {{ $loop->index + 1 == $pageIndex ? 'carousel-active border' : '' }}"
								     data-id="{{$page->id}}" data-index="{{$loop->index+1}}"
								     data-src="{{page_media_path($page->attachment_path)}}">
									{{ number_en_to_bn($loop->index + 1) }}
								</div>
							@endforeach
						@endif
					</div>
					
					<button id="right-btn"
					        class="relative size-9 select-none rounded-md border border-gray-900 text-center align-middle font-sans text-xs font-medium uppercase text-gray-900 transition-all hover:opacity-75 focus:ring focus:ring-gray-300 active:opacity-[0.85] disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
					        type="button">
	                        <span class="absolute transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
	                            <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512"
	                                 class="size-4 rotate-180" xmlns="http://www.w3.org/2000/svg">
									<path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path>
								</svg>
	                        </span>
					</button>
				</div>
			</div>
			
			<div class="relative col-span-1 w-full md:max-w-44 md:flex md:justify-self-end">
				<div class="absolute inset-y-0 end-0 flex items-center pointer-events-none">
					<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
					     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
					     class="mr-2 size-4">
						<path d="M8 2v4"></path>
						<path d="M16 2v4"></path>
						<rect width="18" height="18" x="3" y="4" rx="2"></rect>
						<path d="M3 10h18"></path>
					</svg>
				</div>
				
				<label for="date-picker" class="hidden sr-only">Select Date</label> <input
					class="w-full inline-flex items-center border border-gray-300 hover:border-gray-400 whitespace-nowrap rounded-md text-sm disabled:pointer-events-none disabled:opacity-50 px-4 justify-start text-left font-normal text-muted-foreground"
					id="date-picker" placeholder="Select Date.."
					readonly="readonly">
			</div>
		</div>
		@if(!empty($paper))
			<div class="grid grid-cols-1 lg:grid-cols-12 gap-2">
				<div class="lg:col-span-6 paper-container print:hidden border overflow-hidden rounded-md">
					<div class="flex flex-col-reverse lg:flex-row gap-2 md:gap-0 mx-4">
						<div class="w-full">
							@if(!empty($pages))
								<div class="relative page-data min-h-80">
									<img class="map_image w-full" loading="lazy"
									     src="{{!empty($pages[$pageIndex-1]) ? route('resize', ['source' => $pages[$pageIndex - 1]->attachment_path, 'width'=>$width]) : ''}}"
									     alt="">
									
									<div class="flex items-center justify-center loader">
										<div class="inline-flex items-center px-4 py-1.5 font-semibold leading-6 text-lg text-black transition ease-in-out duration-150 cursor-not-allowed"
										     disabled="">
											<svg class="animate-spin -ml-1 mr-3 size-8 text-black"
											     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
												<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
												        stroke-width="4"></circle>
												<path class="opacity-75" fill="currentColor"
												      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
											</svg>
											অপেক্ষা করুন...
										</div>
									</div>
									
									@if(!empty($pages[$pageIndex-1]) && count($pages[$pageIndex-1]->maps) > 0)
										@foreach($pages[$pageIndex-1]->maps as $map)
											<div class="map-item" data-id="{{$map->id}}"
											     data-page="{{$pages[$pageIndex-1]->id}}"
											     data-x="{{$map->x}}"
											     data-y="{{$map->y}}"
											     data-w="{{$map->w}}"
											     data-h="{{$map->h}}"
											     data-r="{{$map->ratio}}"
											     data-active="{{$map->is_visible}}"
											></div>
										@endforeach
									@endif
									
									<div class="absolute top-1/2 w-full">
										<button {{ $pageIndex === 1 ? 'disabled' : '' }} id="left-page-btn"
										        class="absolute top-[50%] -translate-x-0 translate-y-[-50%] left-0 bg-rose-800 opacity-50 hover:opacity-100 text-white cursor-pointer py-3 rounded">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0"
											     viewBox="0 0 320 512" height="24" width="24"
											     xmlns="http://www.w3.org/2000/svg">
												<path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path>
											</svg>
										</button>
										
										<button {{ $pageIndex === count($pages) ? 'disabled' : '' }} id="right-page-btn"
										        class="absolute top-[50%] -translate-x-0 translate-y-[-50%] right-0 bg-rose-800 opacity-50 hover:opacity-100 text-white cursor-pointer py-3 rounded">
											<svg stroke="currentColor" fill="currentColor" stroke-width="0"
											     viewBox="0 0 320 512" height="24" width="24"
											     xmlns="http://www.w3.org/2000/svg">
												<path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path>
											</svg>
										</button>
									</div>
								</div>
							@endif
						</div>
					</div>
				</div>
				
				<div class="preview-container border rounded-md overflow-hidden print:block print:w-full hidden lg:block lg:col-span-6 print:border-none print:p-0">
					<div class="moveable-item">
						<div class="relative flex flex-col md:flex-row justify-between items-start md:items-center p-2 bg-emerald-300 bg-opacity-20 gap-2 rounded print:hidden">
							<div class="w-full md:w-fit flex flex-col md:flex-row md:justify-center items-center gap-1">
								<div class="flex justify-center items-center gap-2 text-xs md:text-sm">
									<button id="tab-image-view" onclick="openTab(this, 'tab1')"
									        class="tab-button flex items-center px-3 py-1 border border-emerald-800 rounded bg-emerald-800 text-white hover:bg-emerald-900">
										ইমেজ ভিউ
									</button>
									<button onclick="openTab(this, 'tab2')"
									        class="hidden tab-button flex items-center px-3 py-1 border border-emerald-800 rounded bg-white hover:bg-emerald-50">
										টেক্সট ভিউ
									</button>
									<button class="bg-emerald-700 text-white p-0.5 rounded-full hover:bg-emerald-950"
									        id="images-download">
										<svg stroke="currentColor" viewBox="0 0 24 24" class="size-6 stroke-none fill-white"
										     xmlns="http://www.w3.org/2000/svg">
											<path fill="none" d="M0 0h24v24H0z"></path>
											<path d="M18 15v3H6v-3H4v3c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-3h-2zm-1-4-1.41-1.41L13 12.17V4h-2v8.17L8.41 9.59 7 11l5 5 5-5z"></path>
										</svg>
									</button>
								</div>
							</div>
							<div class="w-full justify-center md:w-fit flex flex-row md:justify-end items-center gap-1 lg:gap-2">
								<div>শেয়ার করুন</div>
								<div x-data class="flex flex-row gap-2">
									<button @click="doShare('facebook');" id="share-facebook" aria-label="facebook"
									        class="bg-gray-300 fill-black hover:fill-white hover:bg-blue-700 rounded-full p-1.5">
										<svg class="size-4" stroke="currentColor" stroke-width="0" viewBox="0 0 24 24"
										     xmlns="http://www.w3.org/2000/svg">
											<path d="M14 13.5H16.5L17.5 9.5H14V7.5C14 6.47062 14 5.5 16 5.5H17.5V2.1401C17.1743 2.09685 15.943 2 14.6429 2C11.9284 2 10 3.65686 10 6.69971V9.5H7V13.5H10V22H14V13.5Z"></path>
										</svg>
									</button>
									<button @click="doShare('whatsapp');" id="share-whatsapp" aria-label="whatsapp"
									        class="bg-gray-300 fill-black hover:fill-white hover:bg-emerald-600 rounded-full p-1">
										<svg class="size-5" stroke="currentColor" stroke-width="0" viewBox="0 0 24 24"
										     height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
											      d="M18.403 5.633A8.919 8.919 0 0 0 12.053 3c-4.948 0-8.976 4.027-8.978 8.977 0 1.582.413 3.126 1.198 4.488L3 21.116l4.759-1.249a8.981 8.981 0 0 0 4.29 1.093h.004c4.947 0 8.975-4.027 8.977-8.977a8.926 8.926 0 0 0-2.627-6.35m-6.35 13.812h-.003a7.446 7.446 0 0 1-3.798-1.041l-.272-.162-2.824.741.753-2.753-.177-.282a7.448 7.448 0 0 1-1.141-3.971c.002-4.114 3.349-7.461 7.465-7.461a7.413 7.413 0 0 1 5.275 2.188 7.42 7.42 0 0 1 2.183 5.279c-.002 4.114-3.349 7.462-7.461 7.462m4.093-5.589c-.225-.113-1.327-.655-1.533-.73-.205-.075-.354-.112-.504.112s-.58.729-.711.879-.262.168-.486.056-.947-.349-1.804-1.113c-.667-.595-1.117-1.329-1.248-1.554s-.014-.346.099-.458c.101-.1.224-.262.336-.393.112-.131.149-.224.224-.374s.038-.281-.019-.393c-.056-.113-.505-1.217-.692-1.666-.181-.435-.366-.377-.504-.383a9.65 9.65 0 0 0-.429-.008.826.826 0 0 0-.599.28c-.206.225-.785.767-.785 1.871s.804 2.171.916 2.321c.112.15 1.582 2.415 3.832 3.387.536.231.954.369 1.279.473.537.171 1.026.146 1.413.089.431-.064 1.327-.542 1.514-1.066.187-.524.187-.973.131-1.067-.056-.094-.207-.151-.43-.263"></path>
										</svg>
									</button>
									<button @click="doShare('twitter');" id="share-twitter" aria-label="twitter"
									        class="bg-gray-300 fill-black hover:fill-white hover:bg-black rounded-full p-1.5">
										<svg class="size-4" stroke="currentColor" stroke-width="0" viewBox="0 0 24 24"
										     xmlns="http://www.w3.org/2000/svg">
											<path d="M17.6874 3.0625L12.6907 8.77425L8.37045 3.0625H2.11328L9.58961 12.8387L2.50378 20.9375H5.53795L11.0068 14.6886L15.7863 20.9375H21.8885L14.095 10.6342L20.7198 3.0625H17.6874ZM16.6232 19.1225L5.65436 4.78217H7.45745L18.3034 19.1225H16.6232Z"></path>
										</svg>
									</button>
									{{--<button @click="doShare('linkedin');" id="share-linkedin" aria-label="linkedin" class="bg-gray-300 fill-black hover:fill-white hover:bg-blue-700 rounded-full p-1.5">
										<svg class="size-4" stroke="currentColor" stroke-width="0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path d="M12.001 9.55005C12.9181 8.61327 14.1121 8 15.501 8C18.5385 8 21.001 10.4624 21.001 13.5V21H19.001V13.5C19.001 11.567 17.434 10 15.501 10C13.568 10 12.001 11.567 12.001 13.5V21H10.001V8.5H12.001V9.55005ZM5.00098 6.5C4.17255 6.5 3.50098 5.82843 3.50098 5C3.50098 4.17157 4.17255 3.5 5.00098 3.5C5.8294 3.5 6.50098 4.17157 6.50098 5C6.50098 5.82843 5.8294 6.5 5.00098 6.5ZM4.00098 8.5H6.00098V21H4.00098V8.5Z"></path>
										</svg>
									</button>--}}
									<button @click="window.print();" aria-label="print"
									        class="bg-gray-300 fill-black hover:fill-white hover:bg-black rounded-full p-1.5">
										<svg class="size-4" stroke="currentColor" stroke-width="0" viewBox="0 0 512 512"
										     xmlns="http://www.w3.org/2000/svg">
											<path d="M399.95 160h-287.9C76.824 160 48 188.803 48 224v138.667h79.899V448H384.1v-85.333H464V224c0-35.197-28.825-64-64.05-64zM352 416H160V288h192v128zm32.101-352H127.899v80H384.1V64z"></path>
										</svg>
									</button>
									
									<button @click="doShare('copy');" id="share-copy" aria-label="copy"
									        class="bg-gray-300 fill-black hover:fill-white hover:bg-black rounded-full p-1.5">
										<svg class="size-4 copy-icon" stroke="currentColor" stroke-width="0" viewBox="0 0 24 24"
										     xmlns="http://www.w3.org/2000/svg">
											<path d="M6.9998 6V3C6.9998 2.44772 7.44752 2 7.9998 2H19.9998C20.5521 2 20.9998 2.44772 20.9998 3V17C20.9998 17.5523 20.5521 18 19.9998 18H16.9998V20.9991C16.9998 21.5519 16.5499 22 15.993 22H4.00666C3.45059 22 3 21.5554 3 20.9991L3.0026 7.00087C3.0027 6.44811 3.45264 6 4.00942 6H6.9998ZM5.00242 8L5.00019 20H14.9998V8H5.00242ZM8.9998 6H16.9998V16H18.9998V4H8.9998V6Z"></path>
										</svg>
										<svg class="size-4 hidden tick-icon fill-white" stroke="currentColor" stroke-width="0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path d="m2.394 13.742 4.743 3.62 7.616-8.704-1.506-1.316-6.384 7.296-3.257-2.486zm19.359-5.084-1.506-1.316-6.369 7.279-.753-.602-1.25 1.562 2.247 1.798z"></path>
										</svg>
									</button>
								</div>
								<div class="lg:hidden print:hidden absolute top-1 right-1 p-1 rounded-full bg-red-200 md:static cursor-pointer" id="mobile-preview-close">
									<svg class="size-6" stroke="currentColor" fill="currentColor" stroke-width="0"
									     viewBox="0 0 512 512">
										<path d="M405 136.798L375.202 107 256 226.202 136.798 107 107 136.798 226.202 256 107 375.202 136.798 405 256 285.798 375.202 405 405 375.202 285.798 256z"></path>
									</svg>
								</div>
							</div>
						</div>
						
						<div class="preview">
							@include('generate.preview')
						</div>
					</div>
				</div>
			</div>
		@else
			<div class="text-xl md:text-3xl flex justify-center items-center min-h-96">
				<div>প্রকাশিত পত্রিকা পাওয়া যায়নি</div>
			</div>
		@endif
	</div>
	
	<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
		<div class="bg-white w-full h-screen relative p-6 overflow-auto">
			<!-- Close button -->
			<button id="closeModal" class="absolute top-0 right-4 text-gray-600 hover:text-black text-4xl print:hidden">&times;
			</button>
			
			<!-- Content container -->
			<div id="modalContent" class="mx-4 my-6 print:block print:w-full print:border-none print:p-0 print:m-0"></div>
		</div>
	</div>
	
	<x-slot name="footer">
		<x-client-footer :settings="$settings"></x-client-footer>
	</x-slot>
	
	@push('scripts')
		<script src="{{assets_path('js/mnpicker.js')}}"></script>
		
		<script>
            const isMobile = window.innerWidth <= 1023;
            let isModalOpen = false;
            const requestZoom = () => {
                const triggerItems = document.querySelectorAll(".zoomable-item");
                const modal = document.getElementById("modal");
                const closeModal = document.getElementById("closeModal");
                const modalContent = document.getElementById("modalContent");

                let movedElement = null;
                let originalParent = null;
                let tabContent = null; // track the .tab-content
                let originalClasses = ""; // store original class list

                // Open modal
                triggerItems.forEach(trigger => {
                    trigger.addEventListener("click", () => {
                        if (isMobile || isModalOpen) return;
                        const item = document.querySelector(".moveable-item");
                        if (!item) return;

                        movedElement = item;
                        originalParent = item.parentNode;

                        // find closest .tab-content
                        tabContent = trigger.closest(".tab-content");
                        if (tabContent) {
                            originalClasses = tabContent.className; // save all classes
                            tabContent.className = tabContent.className.replace(/lg:max-h-\[852px\]/g, "h-full");
                        }

                        modalContent.appendChild(movedElement);
                        modal.classList.remove("hidden");
                        modal.classList.add("flex");

                        document.body.style.overflowY = "hidden";
                        isModalOpen = true;

                        document.querySelectorAll(".zoomable-item").forEach(item => {
                            item.classList.add("cursor-default");
                            item.classList.remove("cursor-pointer");
                        })
                    });
                });

                // Close modal
                closeModal.addEventListener("click", () => {
                    if (movedElement && originalParent) {
                        originalParent.appendChild(movedElement);

                        // restore tab-content classes
                        if (tabContent) {
                            tabContent.className = originalClasses;
                        }

                        movedElement = null;
                        originalParent = null;
                        tabContent = null;
                    }
                    modal.classList.add("hidden");
                    modal.classList.remove("flex");
                    document.body.style.overflowY = "initial";
                    isModalOpen = false;

                    document.querySelectorAll(".zoomable-item").forEach(item => {
                        item.classList.remove("cursor-default");
                        item.classList.add("cursor-pointer");
                    })
                });
            }

            requestZoom();
		</script>
		
		<script>
            const editionSelector = document.getElementById('edition');
            const baseUrl = '{{ env('APP_URL') }}';

            const copyIcon = document.querySelector('.copy-icon');
            const tickIcon = document.querySelector('.tick-icon');

            const selectedDate = "{{$date}}";
            const datepicker = mnpicker("#date-picker", {
                maxDate: new Date(),
                minDate: new Date(2000, 0, 1),
                dateFormat: "Y-m-d",
                defaultDate: selectedDate,
                disableMobile: true,
                selectedBgColor: "#1f2937",
                selectedTextColor: "#fff",
                onChange: function (selectedDates, dateStr, instance) {
                    sendRequest(editionSelector.value, dateStr);
                }
            });

            editionSelector.addEventListener('change', function () {
                sendRequest(editionSelector.value, datepicker.getValue());
            });

            function sendRequest(edition, date) {
                window.location.href = `${baseUrl}?edition=${edition}&date=${date}`;
            }

            function convertNumberToBangla(number) {
                const englishToBanglaDigits = {
                    '0': '০',
                    '1': '১',
                    '2': '২',
                    '3': '৩',
                    '4': '৪',
                    '5': '৫',
                    '6': '৬',
                    '7': '৭',
                    '8': '৮',
                    '9': '৯'
                };

                const numberString = number.toString();

                let banglaNumberString = '';
                for (let i = 0; i < numberString.length; i++) {
                    const char = numberString[i];
                    banglaNumberString += englishToBanglaDigits[char] || char;
                }

                return banglaNumberString;
            }
			
			@if(!empty($paper))
            let selectedPreview = {{$previewId}} === 0 ? undefined : {{$previewId}};
            let selectedPage = {{$pageId}};
            let selectedIndex = {{$pageIndex}};

            // end of refresh page
            document.addEventListener('DOMContentLoaded', () => {
                const leftBtn = document.getElementById('left-btn');
                const rightBtn = document.getElementById('right-btn');
                const targetDiv = document.querySelector('.preview');
                const pageData = document.querySelector('.page-data');
                const paperContainer = document.querySelector('.paper-container');
                const previewContainer = document.querySelector('.preview-container');

                const pagesCount = {{ !empty($paper) ? count($paper->pages) : 0 }};
                if (pagesCount < 1) {
                    return;
                }

                const carouselItems = document.querySelectorAll('.carousel-item');
                let activeImage = document.querySelector(`.carousel-item[data-index="{{$pageIndex}}"]`)?.dataset.src;

                // Clear all active classes
                const clearActiveClasses = () => {
                    carouselItems.forEach(item => item.classList.remove('carousel-active'));
                };

                const updatePageUrl = (pageIndex) => {
                    const url = new URL(window.location.href);
                    url.searchParams.set('page', pageIndex);  // update page
                    url.searchParams.delete('id');            // remove id
                    history.replaceState(null, '', url);      // update browser URL without reload
                };

                const attachPageButtonListeners = () => {
                    const leftPageBtn = document.getElementById('left-page-btn');
                    const rightPageBtn = document.getElementById('right-page-btn');

                    if (leftPageBtn) {
                        // Remove existing listeners to prevent duplicates
                        leftPageBtn.replaceWith(leftPageBtn.cloneNode(true));
                        const newLeftPageBtn = document.getElementById('left-page-btn');

                        newLeftPageBtn.addEventListener('click', (e) => {
                            e.preventDefault();
                            if (!newLeftPageBtn.disabled) {
                                navigatePage('prev');
                            }
                        });
                    }

                    if (rightPageBtn) {
                        rightPageBtn.replaceWith(rightPageBtn.cloneNode(true));
                        const newRightPageBtn = document.getElementById('right-page-btn');

                        newRightPageBtn.addEventListener('click', (e) => {
                            e.preventDefault();
                            if (!newRightPageBtn.disabled) {
                                navigatePage('next');
                            }
                        });
                    }
                };

                // Update active page, carousel, preview, and buttons
                const setActiveClasses = (index, initial = false) => {
                    selectedIndex = index;
                    const carouselItem = document.querySelector(`.carousel-item[data-index="${index}"]`);
                    if (!carouselItem) return;

                    activeImage = carouselItem.dataset.src;
                    selectedPage = parseInt(carouselItem.dataset.id);

                    carouselItem?.classList.add('carousel-active');
                    if (isMobile) {
                        carouselItem?.scrollIntoView({block: 'nearest', inline: 'center'});
                    }

                    if (initial) return;

                    updatePageUrl(selectedPage);
                    // Fetch page content & preview
                    fetch(`{{ url('/page-view') }}?page=${selectedPage}`)
                        .then(res => res.json())
                        .then(data => {
                            selectedPreview = data.previewId !== 0 ? data.previewId : undefined;

                            if (pageData) pageData.innerHTML = data.page;
                            if (targetDiv) targetDiv.innerHTML = data.preview;

                            openTab(document.getElementById('tab-image-view'), 'tab1');
                            pageMapLoader();
                            updateButtons();
                            attachPageButtonListeners();
                            requestZoom();
                        })
                        .catch(err => console.error('Error fetching data:', err));
                };

                // Handle carousel/page click
                const handleClick = (item) => {
                    clearActiveClasses();
                    setActiveClasses(item.dataset.index);
                };

                // Attach click events
                carouselItems.forEach(item => item.addEventListener('click', () => handleClick(item)));

                // Navigate page (prev/next)
                const navigatePage = (direction) => {
                    let newIndex = selectedIndex;
                    if (direction === 'next' && selectedIndex < pagesCount) {
                        newIndex = selectedIndex + 1;
                    } else if (direction === 'prev' && selectedIndex > 1) {
                        newIndex = selectedIndex - 1;
                    }

                    if (newIndex < 0 || newIndex === selectedIndex) {
                        console.log("Navigation blocked - invalid index", newIndex, selectedIndex);
                        return;
                    }

                    clearActiveClasses();
                    setActiveClasses(newIndex);
                    updateButtons();
                };

                // Update button disabled state
                const updateButtons = () => {
                    if (leftBtn) {
                        leftBtn.disabled = selectedIndex === 1;
                        leftBtn.classList.toggle('opacity-50', selectedIndex === 1);
                    }
                    if (rightBtn) {
                        rightBtn.disabled = selectedIndex === pagesCount;
                        rightBtn.classList.toggle('opacity-50', selectedIndex === pagesCount);
                    }

                    // Update page overlay navigation buttons
                    const leftPageBtn = document.getElementById('left-page-btn');
                    const rightPageBtn = document.getElementById('right-page-btn');
                    if (leftPageBtn) {
                        leftPageBtn.disabled = selectedIndex === 1;
                        leftPageBtn.classList.toggle('opacity-25', selectedIndex === 1);
                    }
                    if (rightPageBtn) {
                        rightPageBtn.disabled = selectedIndex === pagesCount;
                        rightPageBtn.classList.toggle('opacity-25', selectedIndex === pagesCount);
                    }
                };

                if (leftBtn) {
                    leftBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        if (!leftBtn.disabled) navigatePage('prev');
                    });
                }

                if (rightBtn) {
                    rightBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        if (!rightBtn.disabled) navigatePage('next');
                    });
                }

                // Initialize first page
                setActiveClasses(selectedIndex, true);
                updateButtons();
                attachPageButtonListeners();

                const pageMapLoader = () => {
                    const image = document.querySelector('.map_image');

                    if (!image) return;

                    const onImageLoad = () => {
                        if (isMobile) window.scrollTo(0, 0);

                        document.querySelector('.loader').style.display = 'none';

                        const ratio = image.naturalWidth / image.width;
                        const mapItems = document.querySelectorAll('.map-item');

                        mapItems.forEach(function (item) {
                            const left = ((item.dataset.x / item.dataset.r) / ratio);
                            const top = ((item.dataset.y / item.dataset.r) / ratio);
                            const width = ((item.dataset.w / item.dataset.r) / ratio);
                            const height = ((item.dataset.h / item.dataset.r) / ratio);

                            item.style.top = `${top}px`;
                            item.style.left = `${left}px`;
                            item.style.width = `${width}px`;
                            item.style.height = `${height}px`;

                            item.addEventListener('mouseenter', function () {
                                item.style.backgroundColor = 'rgba(255, 0, 0, 0.2)';
                            });

                            item.addEventListener('mouseleave', function () {
                                item.style.backgroundColor = 'rgba(255, 0, 0, 0)';
                            });

                            item.addEventListener('click', function () {
                                const id = item.dataset.id;
                                const page = item.dataset.page;

                                selectedPreview = id;

                                fetch('{{ route('preview') }}?page=' + page + '&id=' + id + '&date=' + selectedDate)
                                    .then(response => response.text())
                                    .then(html => {
                                        if (targetDiv) {
                                            targetDiv.dataset.dateCustom = datepicker.getValue();

                                            targetDiv.innerHTML = html;
                                            openTab(document.getElementById('tab-image-view'), 'tab1');

                                            requestZoom();

                                            if (isMobile) {
                                                paperContainer.classList.add('hidden');
                                                previewContainer.classList.remove('hidden');
                                                previewContainer.classList.add('block');
                                            }
                                        } else {
                                            console.error(`Div not found.`);
                                        }
                                    })
                                    .catch(error => console.error('Error fetching data:', error));
                            });
                        });

                        const previewVisibility = {!! json_encode($visibleOnMobile ?? false) !!};
                        if (isMobile && previewVisibility) {
                            paperContainer.classList.add('hidden');
                            previewContainer.classList.remove('hidden');
                            previewContainer.classList.add('block');
                        }
                    };

                    // Attach listener
                    image.addEventListener('load', onImageLoad);

                    // Check if already cached and loaded
                    if (image.complete && image.naturalWidth !== 0) {
                        onImageLoad();
                    }
                };

                pageMapLoader();

                document.getElementById('images-download').addEventListener('click', (e) => {
                    e.preventDefault();

                    downloadImages();
                });

                const downloadImages = () => {
                    window.open(`${baseUrl}/download?page=${document.querySelector('div[data-page]').getAttribute('data-page') ?? 0}&id=${selectedPreview}&downloadable=true&date=${datepicker.getValue()}`)
                }

                document.getElementById('mobile-preview-close').addEventListener('click', () => {
                    paperContainer.classList.remove('hidden');
                    previewContainer.classList.remove('block');
                    previewContainer.classList.add('hidden');
                });
            });

            // tab item change
            function openTab(button, tabId) {
                document.querySelectorAll('.tab-button').forEach(btn => {
                    btn.classList.remove('bg-emerald-800', 'text-white', 'hover:bg-emerald-900');
                    btn.classList.add('bg-white', 'hover:bg-emerald-50');
                });

                button.classList.remove('bg-white', 'hover:bg-emerald-50');
                button.classList.add('bg-emerald-800', 'text-white', 'hover:bg-emerald-900');

                document.querySelectorAll('.tab-content').forEach(tab => {
                    tab.classList.add('hidden');
                });

                document.getElementById(tabId).classList.remove('hidden');
            }

            function doShare(type) {
                const shareableURL = window.location.origin + '?edition=' + editionSelector.value + '&date=' + datepicker.getValue() + '&page=' + selectedPage + '&id=' + selectedPreview;
                const url = encodeURIComponent(shareableURL);
                switch (type) {
                    case 'facebook':
                        shareAction('https://www.facebook.com/sharer/sharer.php?u=' + url);
                        break;
                    case 'twitter':
                        shareAction('https://twitter.com/intent/tweet?url=' + url);
                        break;
                    case 'whatsapp':
                        shareAction('https://api.whatsapp.com/send?text=' + url);
                        break;
                    case 'copy':
                        copyAction(shareableURL);
                        break;
                }
            }

            function shareAction(url) {
                window.open(url, '_blank');
            }

            function copyAction(url) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(() => {
                        console.log('copied');

                        tickIcon.classList.remove('hidden');
                        tickIcon.parentElement.classList.add('bg-green-600');
                        tickIcon.parentElement.classList.add('hover:bg-green-700');
                        copyIcon.classList.add('hidden');
                        setTimeout(() => {
                            tickIcon.classList.add('hidden');
                            tickIcon.parentElement.classList.remove('bg-green-600');
                            tickIcon.parentElement.classList.remove('hover:bg-green-700');
                            copyIcon.classList.remove('hidden');
                        }, 1500);
                    }).catch(err => {
                        console.error('Failed to copy text: ', err);
                    });
                } else {
                    const textArea = document.createElement('textarea');
                    textArea.value = url;
                    document.body.appendChild(textArea);
                    textArea.select();
                    try {
                        document.execCommand('copy');

                        tickIcon.classList.remove('hidden');
                        tickIcon.parentElement.classList.add('bg-green-600');
                        tickIcon.parentElement.classList.add('hover:bg-green-700');
                        copyIcon.classList.add('hidden');
                        setTimeout(() => {
                            tickIcon.classList.add('hidden');
                            tickIcon.parentElement.classList.remove('bg-green-600');
                            tickIcon.parentElement.classList.remove('hover:bg-green-700');
                            copyIcon.classList.remove('hidden');
                        }, 1500);
                    } catch (err) {
                        console.error('Fallback: Oops, unable to copy', err);
                    }
                    document.body.removeChild(textArea);
                }
            }
			@endif
		</script>
	@endpush
</x-client-layout>
