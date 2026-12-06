<img class="map_image" loading="lazy" src="{{route('resize', ['source' => $page->attachment_path, 'width'=>$width])}}" alt="">

<div class="flex items-center justify-center loader">
	<div class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-lg text-black transition ease-in-out duration-150 cursor-not-allowed" disabled="">
		<svg class="animate-spin -ml-1 mr-3 size-8 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
			<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
			<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
		</svg>
		অপেক্ষা করুন...
	</div>
</div>

@foreach($page->maps as $map)
	<div class="map-item" data-id="{{$map->id}}" data-page="{{$page->id}}"
	     data-x="{{$map->x}}"
	     data-y="{{$map->y}}"
	     data-w="{{$map->w}}"
	     data-h="{{$map->h}}"
	     data-r="{{$map->ratio}}"
	     data-active="{{$map->is_visible}}"
	></div>
@endforeach

<div class="absolute top-1/2 w-full">
	<button id="left-page-btn" class="absolute top-[50%] -translate-x-0 translate-y-[-50%] left-0 bg-rose-800 opacity-50 hover:opacity-100 text-white cursor-pointer py-3 rounded">
		<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512" height="24" width="24" xmlns="http://www.w3.org/2000/svg">
			<path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path>
		</svg>
	</button>
	
	<button id="right-page-btn" class="absolute top-[50%] -translate-x-0 translate-y-[-50%] right-0 bg-rose-800 opacity-50 hover:opacity-100 text-white cursor-pointer py-3 rounded">
		<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512" height="24" width="24" xmlns="http://www.w3.org/2000/svg">
			<path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path>
		</svg>
	</button>
</div>