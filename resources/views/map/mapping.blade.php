<x-app-layout>
	@section('title', 'Create Mapping | ePaper')
	
	<x-slot name="header" :sticky="true">
		<div class="flex items-center justify-between gap-8">
			<div class="flex items-center divide-x">
				<div class="flex items-center gap-2 px-2">
					<a href="{{route('pages.index', ['id' => $page->paper->id])}}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-green-900/20">
						<svg class="size-6" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512">
							<path d="M427 234.625H167.296l119.702-119.702L256 85 85 256l171 171 29.922-29.924-118.626-119.701H427v-42.75z"></path>
						</svg>
					</a>
					
					<h2 class="font-semibold text-xl text-gray-800 leading-tight">
						{{ __('Page Mapping') }}
					</h2>
				</div>
				
				<div class="px-2">
					<button id="create-map" disabled
					        class="flex select-none items-center gap-3 rounded-lg bg-gray-900 py-2 px-4 text-center align-middle font-sans text-xs font-bold uppercase text-white shadow-md shadow-gray-900/10 transition-all hover:shadow-lg hover:shadow-gray-900/20 focus:opacity-[0.85] focus:shadow-none active:opacity-[0.85] active:shadow-none disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none">
						<svg class="size-4 text-white" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256">
							<path d="M152,40a8,8,0,0,1-8,8H112a8,8,0,0,1,0-16h32A8,8,0,0,1,152,40Zm-8,168H112a8,8,0,0,0,0,16h32a8,8,0,0,0,0-16ZM208,48V72a8,8,0,0,0,16,0V48a16,16,0,0,0-16-16H184a8,8,0,0,0,0,16Zm8,56a8,8,0,0,0-8,8v32a8,8,0,0,0,16,0V112A8,8,0,0,0,216,104ZM40,152a8,8,0,0,0,8-8V112a8,8,0,0,0-16,0v32A8,8,0,0,0,40,152Zm32,56H48V184a8,8,0,0,0-16,0v24a16,16,0,0,0,16,16H72a8,8,0,0,0,0-16ZM72,32H48A16,16,0,0,0,32,48V72a8,8,0,0,0,16,0V48H72a8,8,0,0,0,0-16ZM240,208H224V192a8,8,0,0,0-16,0v16H192a8,8,0,0,0,0,16h16v16a8,8,0,0,0,16,0V224h16a8,8,0,0,0,0-16Z"></path>
						</svg>
						Add New Map
					</button>
				</div>
			</div>
			
			<div aria-live="polite">
				<p id="mapping-status" class="text-lg font-bold" hidden></p>
			</div>
			
			<div class="flex justify-end items-center divide-x">
				<div class="px-2">
					<a href="{{route('mappings.restoreView', ['page_id' => $page->id])}}" class="size-10 select-none rounded-full flex justify-center items-center text-gray-800 transition-all hover:bg-green-900/10 group active:bg-green-900/20">
						<svg class="size-6 group-hover:fill-green-700" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
							<path fill="none" d="M0 0h24v24H0V0z"></path>
							<path d="M13 3a9 9 0 0 0-9 9H1l4 3.99L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18zm-1 5v5l4.25 2.52.77-1.28-3.52-2.09V8z"></path>
						</svg>
					</a>
				</div>
			</div>
		</div>
	</x-slot>
	
	<div class="py-6">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex justify-center">
				<div id="canvas" class="relative w-[900px]">
					<img id="paper" alt="paper" style="width:100%; height:auto" src="{{page_media_path($page->attachment_path)}}"/>
				</div>
			</div>
		</div>
	</div>
	
	
	<x-modal-non-key name="map-edit">
		<form id="editForm" enctype="multipart/form-data">
			@csrf
			
			<div class="rounded-t shadow-md p-4">
				<div class="flex justify-between items-center">
					<h2 class="text-lg"><span id="edit_id"></span></h2>
					
					<x-secondary-button x-on:click="$dispatch('close')">
						<svg class="size-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512">
							<path d="M405 136.798L375.202 107 256 226.202 136.798 107 107 136.798 226.202 256 107 375.202 136.798 405 256 285.798 375.202 405 405 375.202 285.798 256z"></path>
						</svg>
					</x-secondary-button>
				</div>
			</div>
			
			<div class="p-4 space-y-6">
				<div>
					<x-input-label for="related_id" :value="__('Next ID')"/>
					<x-text-input id="related_id" name="related_id" type="number" class="mt-1 block w-full"/>
				</div>
				
				<div class="hidden">
					<x-input-label for="map_id" :value="__('ID')"/>
					<x-text-input id="map_id" name="map_id" type="number" class="mt-1 block w-full" x-model="value"/>
				</div>
				
				<div>
					<div class="flex flex-col gap-4 md:flex-row md:justify-end md:items-center">
						<div class="w-1/2">
							<x-input-label for="attachment_path" :value="__('Attachment')"/>
							<x-text-input id="attachment_path" name="attachment_path" type="file" accept="image/jpeg,image/png"
							              class="!shadow-none overflow-x-hidden border-none rounded-none w-full mt-2 focus:outline-0 focus:ring-0 file:mr-4 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100 file:py-3"/>
							<x-input-error :messages="$errors->get('attachment_path')" class="mt-2"/>
						</div>
						
						<div class="w-1/2 image-preview">
							<img id="previewImage" src="#" alt="Preview" style="max-width: 100%; max-height: 200px;"/>
						</div>
					</div>
				</div>
				
				<div>
					<x-input-label for="is_visible" :value="__('Visible on page load')"/>
					<div class="relative flex w-full max-w-[24rem] flex-col rounded-xl bg-white bg-clip-border text-gray-700">
						<nav class="flex flex-row gap-1 font-sans text-base font-normal text-blue-gray-700">
							<div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none text-start hover:bg-blue-gray-50 hover:bg-opacity-80 hover:text-blue-gray-900 focus:bg-blue-gray-50 focus:bg-opacity-80 focus:text-blue-gray-900 active:bg-blue-gray-50 active:bg-opacity-80 active:text-blue-gray-900">
								<label class="flex items-center w-full py-2 cursor-pointer">
									<span class="flex w-fit">
										<span class="grid mr-3 place-items-center">
											<span class="inline-flex items-center">
												<label class="relative flex items-center p-0 rounded-full cursor-pointer">
													<input name="is_visible" id="status-visible" type="radio" value="1" class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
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
	                                        Visible
	                                    </span>
	                                </span> </label>
							</div>
							
							<div role="button" class="flex items-center w-full p-0 leading-tight transition-all rounded-lg outline-none text-start hover:bg-blue-gray-50 hover:bg-opacity-80 hover:text-blue-gray-900 focus:bg-blue-gray-50 focus:bg-opacity-80 focus:text-blue-gray-900 active:bg-blue-gray-50 active:bg-opacity-80 active:text-blue-gray-900">
								<label class="flex items-center w-full py-2 cursor-pointer">
	                            <span class="flex w-fit">
                                    <span class="grid mr-3 place-items-center">
                                        <span class="inline-flex items-center">
                                            <label class="relative flex items-center p-0 rounded-full cursor-pointer">
                                                <input name="is_visible" id="visible-inactive" type="radio" value="2" class="before:content[''] peer relative h-5 w-5 cursor-pointer appearance-none rounded-full border border-blue-gray-200 text-gray-900 transition-all before:absolute before:top-2/4 before:left-2/4 before:block before:h-12 before:w-12 before:-translate-y-2/4 before:-translate-x-2/4 before:rounded-full before:bg-blue-gray-500 before:opacity-0 before:transition-opacity checked:border-gray-900 checked:before:bg-gray-900 hover:before:opacity-0"/>
                                                <span class="absolute text-gray-900 transition-opacity opacity-0 pointer-events-none top-2/4 left-2/4 -translate-y-2/4 -translate-x-2/4 peer-checked:opacity-100">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor">
                                                      <circle data-name="ellipse" cx="8" cy="8" r="8"></circle>
                                                    </svg>
                                                </span>
                                            </label>
                                        </span>
                                    </span>
                                    <span class="block font-sans text-base antialiased font-medium leading-relaxed text-blue-gray-400">
                                        Invisible
                                    </span>
                                </span> </label>
							</div>
						</nav>
					</div>
					<x-input-error :messages="$errors->get('status')" class="mt-2"/>
				</div>
				
				<div>
					<x-input-label for="details" :value="__('Details')" class="mb-2"/>
					<x-text-area id="details" name="details" class="mt-1 block w-full"></x-text-area>
				</div>
			</div>
			
			
			<div class="mt-6 p-4 flex justify-end">
				<x-primary-button class="ms-3">
					{{ __('Save') }}
				</x-primary-button>
			</div>
		</form>
	</x-modal-non-key>
	
	@section('scripts')
		<script src="{{assets_path('/js/jquery/jquery.min.js')}}"></script>
		<script src="{{assets_path('/js/jquery/jquery-ui/jquery-ui.min.js')}}"></script>
		<script src="{{assets_path('/js/tinymce/tinymce.min.js')}}"></script>
		
		<script>
            const editorReady = tinymce.init({
                selector: 'textarea#details',
                menubar: false,
                height: 300,
                plugins: 'code table lists',
                toolbar1: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | indent outdent',
                toolbar2: 'bullist numlist | code | table'
            });
		</script>
		
		<script>
            const Helpers = {
                getUID: function () {
                    const x = Math.floor((Math.random() * 1000) + 1);
                    const y = Math.floor((Math.random() * 2000) + 1000);
                    const z = Date.now();
                    return "uid-" + (x * y * z).toString();
                }
            }

            const paperImage = document.getElementById('paper');
            const $createMap = $('#create-map');
            let ratio;

            function MapData(t, l, w, h, mapId) {
                this.t = t;
                this.l = l;
                this.w = w;
                this.h = h;
                this.ratio = ratio;
                this.mapId = mapId;
                this.pageId = "{{$page->id}}";
                this.id = Helpers.getUID();
            }

            const MapCollection = new function () {
                this.collection = [];

                this.add = function (map) {
                    this.collection.push(map);
                    MapCollectionCanvas.add(map);
                    return map.id;
                };

                this.getIndexById = function (id) {
                    for (let k in this.collection) {
                        if (this.collection[k].id === id) {
                            return k;
                        }
                    }
                };

                this.getIndexByMapId = function (mapId) {
                    for (let k in this.collection) {
                        if (this.collection[k].mapId === mapId) {
                            return k;
                        }
                    }
                };
            }

            let statusTimeout;
            function showStatus(message) {
                const status = document.getElementById('mapping-status');
                status.textContent = message;
                status.hidden = false;
                clearTimeout(statusTimeout);
                statusTimeout = setTimeout(() => { status.hidden = true; }, 5000);
            }

            const MapCollectionCanvas = new function () {
                function setBusy($element, busy) {
                    $element.find('button').prop('disabled', busy);
                    $element.draggable(busy ? 'disable' : 'enable');
                    $element.resizable(busy ? 'disable' : 'enable');
                }

                function updateUI(id, resized = false) {
                    const index = MapCollection.getIndexById(id);

                    const $element = $(`#${id}`);
                    MapCollection.collection[index].w = parseFloat($element.css("width")) + 12;
                    MapCollection.collection[index].h = parseFloat($element.css("height")) + 12;
                    MapCollection.collection[index].t = parseFloat($element.css("top"));
                    MapCollection.collection[index].l = parseFloat($element.css("left"));

                    if (resized) {
                        $element.removeClass("area-saved").addClass("area-unsaved");
                        $element.find('.btnSave').removeClass("!hidden").addClass("inline-block");
                    }
                }

                this.add = function (map) {
                    const activeClass = map.mapId !== undefined ? "area-saved" : "area-unsaved";

                    const string = `
						<div id="${map.id}" data-id="${map.id}" data-mapid="${map.mapId}" class="area ${activeClass}" style="box-sizing: content-box; top: ${(map.t)}px; left: ${(map.l)}px; width: ${(map.w)}px; height: ${(map.h) + 'px'}">
					        <div class="flex items-center gap-1" style="position: absolute; top: 0; left: 0">
					            <button data-id="${map.id}" class="btnEdit p-1 block w-fit bg-blue-500 text-white hover:bg-blue-600 text-xs">
					                <svg class="size-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24">
					                    <path fill="none" d="M0 0h24v24H0z"></path>
					                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a.996.996 0 0 0 0-1.41l-2.34-2.34a.996.996 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"></path>
					                </svg>
					            </button>
					            <button data-id="${map.id}" class="btnDelete p-1 block w-fit bg-red-500 text-white hover:bg-red-600 text-xs">
					                <svg class="size-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
					                    <path fill="none" d="M0 0h24v24H0V0z"></path>
					                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM8 9h8v10H8V9zm7.5-5-1-1h-5l-1 1H5v2h14V4z"></path>
					                </svg>
					            </button>
                            <button data-id="${map.id}" title="Copy map ID. Shift-click to duplicate the mapping box." class="${activeClass === 'area-saved' ? 'inline-block' : ' hidden'} btnCopy p-1 block w-fit bg-gray-700 text-white hover:bg-gray-900 text-xs">
					                <svg class="size-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512">
					                    <rect width="336" height="336" x="128" y="128" fill="none" stroke-linejoin="round" stroke-width="32" rx="57" ry="57"></rect>
					                    <path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="m383.5 128 .5-24a56.16 56.16 0 0 0-56-56H112a64.19 64.19 0 0 0-64 64v216a56.16 56.16 0 0 0 56 56h24"></path>
					                </svg>
					            </button>
					            <button data-id="${map.id}" class="${activeClass === 'area-saved' ? '!hidden' : ''} btnSave p-1 block w-fit bg-green-500 text-white hover:bg-green-600 text-xs">
					                <svg class="size-4" stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 512 512">
					                    <path fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="32" d="M380.93 57.37A32 32 0 0 0 358.3 48H94.22A46.21 46.21 0 0 0 48 94.22v323.56A46.21 46.21 0 0 0 94.22 464h323.56A46.36 46.36 0 0 0 464 417.78V153.7a32 32 0 0 0-9.37-22.63zM256 416a64 64 0 1 1 64-64 63.92 63.92 0 0 1-64 64zm48-224H112a16 16 0 0 1-16-16v-64a16 16 0 0 1 16-16h192a16 16 0 0 1 16 16v64a16 16 0 0 1-16 16z"></path>
					                </svg>
					            </button>
					        </div>
					    </div>`;

                    $("#canvas").append(string);
                    map.w += 12;
                    map.h += 12;
                    $("#" + map.id).resizable({
                        containment: '#canvas',
                        handles: "n, e, s, w, nw, ne, sw, se",
                        minHeight: 1,
                        minWidth: 1,
                        stop: function () {
                            const id = $(this).attr("id");
                            updateUI(id, true);
                        }
                    }).draggable({
                        containment: '#canvas',
                        stop: function () {
                            const id = $(this).attr("id");
                            updateUI(id, true);
                        }
                    });
                };

                this.remove = async function (id) {
                    const map = MapCollection.collection[MapCollection.getIndexById(id)];
                    const $element = $('#' + id);

                    if (map.mapId !== undefined) {
                        if (!confirm('Are you sure?')) {
                            return;
                        }

                        setBusy($element, true);
                        try {
                            await $.ajax({
                                method: 'DELETE',
                                headers: {'X-CSRF-TOKEN': "{{csrf_token()}}"},
                                data: {id: map.mapId},
                                url: "{{route('mappings.destroy')}}",
                            });
                        } catch (xhr) {
                            setBusy($element, false);
                            showStatus(xhr.responseJSON?.message || 'Error deleting map.');
                            return;
                        }
                    }

                    $element.remove();
                    MapCollection.collection.splice(MapCollection.getIndexById(id), 1);
                };

                this.save = async function (id) {
                    const map = MapCollection.collection[MapCollection.getIndexById(id)];
                    const $element = $('#' + id);
                    setBusy($element, true);
                    try {
                        const response = await $.ajax({
                            data: map,
                            url: "{{route('mappings.save')}}",
                            method: 'POST',
                            headers: {'X-CSRF-TOKEN': "{{csrf_token()}}"},
                        });
                        map.mapId = response.result.id;
                        $element.attr('data-mapid', map.mapId).removeClass('area-unsaved').addClass('area-saved');
                        $element.find('.btnSave').removeClass('inline-block').addClass('!hidden');
                        $element.find('.btnCopy').removeClass('hidden').addClass('inline-block');
                        showStatus('Success');
                    } catch (xhr) {
                        showStatus(xhr.responseJSON?.message || 'Error saving map.');
                    } finally {
                        setBusy($element, false);
                    }
                };
            };

            function addMap(top, left, width, height) {
                const maxWidth = paperImage.clientWidth - 12;
                const maxHeight = paperImage.clientHeight - 12;
                width = Math.min(width, maxWidth);
                height = Math.min(height, maxHeight);
                if (width < 1 || height < 1) {
                    showStatus('The newspaper image is too small to place a mapping.');
                    return;
                }

                MapCollection.add(new MapData(
                    Math.max(0, Math.min(top, maxHeight - height)),
                    Math.max(0, Math.min(left, maxWidth - width)),
                    width,
                    height
                ));
            }

            $createMap.on('click', function () {
                addMap(window.scrollY || 100, 10, 150, 150);
            });

            $(document).on("click", ".btnSave", function (e) {
                e.preventDefault();
                const id = $(this).attr("data-id");
                MapCollectionCanvas.save(id);
            });

            $(document).on("click", ".btnDelete", function (e) {
                e.preventDefault();
                const id = $(this).attr("data-id");
                MapCollectionCanvas.remove(id);
            });

            $('#attachment_path').change(function () {
                readURL(this);
            });

            function readURL(input) {
                if (input.files && input.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function (e) {
                        $('#previewImage').attr('src', e.target.result);
                        $('#previewImage').css('display', 'block');
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }

            $(document).on("click", ".btnEdit", function (e) {
                e.preventDefault();

                const buttonDataId = e.currentTarget.getAttribute('data-id');
                const targetDiv = document.getElementById(buttonDataId);
                const id = targetDiv.getAttribute('data-mapid');

                // const id = $(this).parent().parent().data('mapid');

                if (id === undefined || id === 'undefined') {
                    alert("Can't edit without saving first");
                } else {
                    $.ajax({
                        dataType: 'json',
                        url: "{{url('/mappings')}}/" + id,
                        success: async function (response) {
                            const [editor] = await editorReady;
                            const relatedValue = response.result.data.related_id;
                            const detailsValue = response.result.data.details;
                            const attachmentPath = response.result.data.attachment_path;
                            const isVisible = response.result.data.is_visible;

                            $('#edit_id').text(id);
                            
                            $('#related_id').val(relatedValue);
                            $('#map_id').val(id);
                            $(`input[name="is_visible"][value=${isVisible}]`).prop('checked', true);
                            editor.setContent(detailsValue ?? '');
                            $('#attachment_path').val('');
                            $('#previewImage').attr('src', attachmentPath ? '{{cropped_media_path("")}}' + attachmentPath : '#')
                                .toggle(Boolean(attachmentPath));

                            window.dispatchEvent(new CustomEvent('open-modal', {
                                detail: {
                                    name: 'map-edit',
                                    value: id,
                                }
                            }));
                        },
                        error: function (xhr) {
                            showStatus(xhr.responseJSON?.message || 'Error loading map.');
                        },
                    });
                }
            });

            $('#editForm').submit(async function (e) {
                e.preventDefault();

                const [editor] = await editorReady;
                let formData = new FormData(this);
                formData.set('details', editor.getContent());

                let mapId = $('#map_id').val();
                $.ajax({
                    url: '{{ url('mappings') }}' + '/' + mapId,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': "{{csrf_token()}}",
                    },
                    success: function (response) {
                        $('#editForm')[0].reset();
                        $('#edit_id').text('');

                        window.dispatchEvent(new CustomEvent('close-modal', {
                            detail: {name: 'map-edit'}
                        }));
                    },
                    error: function (xhr) {
                        showStatus(xhr.responseJSON?.message || 'Error updating map.');
                    }
                });
            });

            $(document).on("click", ".btnCopy", function (e) {
                e.preventDefault();

                const buttonDataId = e.currentTarget.getAttribute('data-id');
                if (e.shiftKey) {
                    const map = MapCollection.collection[MapCollection.getIndexById(buttonDataId)];
                    addMap(map.t + 12, map.l + 12, map.w - 12, map.h - 12);
                    return;
                }
                const targetDiv = document.getElementById(buttonDataId);
                const id = targetDiv.getAttribute('data-mapid');
                
                // const id = $(this).parent().parent().data('mapid');

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(id).then(() => {
                        showFeedback($(this));
                    }).catch(err => {
                        console.error('Failed to copy text: ', err);
                    });
                } else {
                    const textArea = document.createElement('textarea');
                    textArea.value = id;
                    document.body.appendChild(textArea);
                    textArea.select();
                    try {
                        document.execCommand('copy');
                        showFeedback($(this));
                    } catch (err) {
                        console.error('Fallback: Oops, unable to copy', err);
                    }
                    document.body.removeChild(textArea);
                }
            });

            function showFeedback(button) {
                button.addClass('copied');

                const message = $('<span class="text-xs bg-green">copied!</span>');
                button.after(message);
                setTimeout(() => {
                    button.removeClass('copied');
                    message.remove();
                }, 1000);
            }

            const mapsData = @json($maps);
            function updateImageScale() {
                const displayedWidth = paperImage.getBoundingClientRect().width;
                if (!paperImage.complete || !paperImage.naturalWidth || !displayedWidth) {
                    $createMap.prop('disabled', true);
                    return;
                }

                const nextRatio = paperImage.naturalWidth / displayedWidth;
                if (ratio === undefined) {
                    ratio = nextRatio;
                    mapsData.forEach(map => {
                        MapCollection.add(new MapData(
                            map.y / ratio,
                            map.x / ratio,
                            map.w / ratio - 12,
                            map.h / ratio - 12,
                            map.id
                        ));
                    });
                } else if (ratio !== nextRatio) {
                    const scale = ratio / nextRatio;
                    ratio = nextRatio;
                    MapCollection.collection.forEach(map => {
                        map.ratio = ratio;
                        map.t *= scale;
                        map.l *= scale;
                        map.w *= scale;
                        map.h *= scale;
                        $('#' + map.id).css({
                            top: map.t, left: map.l, width: map.w - 12, height: map.h - 12,
                        });
                    });
                }

                $createMap.prop('disabled', false);
            }

            function showImageError() {
                $createMap.prop('disabled', true);
                showStatus('The newspaper page image could not be loaded.');
            }

            paperImage.addEventListener('load', updateImageScale);
            paperImage.addEventListener('error', showImageError);
            new ResizeObserver(updateImageScale).observe(paperImage);
            if (paperImage.complete && !paperImage.naturalWidth) {
                showImageError();
            } else {
                updateImageScale();
            }
		</script>
	@endsection
</x-app-layout>
