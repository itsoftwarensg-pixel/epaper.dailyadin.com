<div class="print:hidden border-b print:border-zinc-600 print:border-dotted block px-2 py-4 lg:p-4 mx-auto lg:py-6">
	<div class="flex justify-center items-center">
		<a href="/" class="max-w-96">
			@if(empty($settings['logo']))
				<x-application-logo class="block h-14 w-auto fill-current text-gray-800"/>
			@else
				<img class="max-h-28 print:h-8" src="{{common_media_path($settings['logo'])}}" alt="{{$settings['site_name'] ?? 'ePaper'}}">
			@endif
		</a>
	</div>
</div>