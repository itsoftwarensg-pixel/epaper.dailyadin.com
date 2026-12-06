<div id="tab1"
     class="tab-content flex flex-col gap-2 items-center py-6 {{!empty($downloadable) ? '' : 'lg:max-h-[852px]'}} overflow-y-auto space-y-6 print:max-h-full print:py-4 px-3">
	@foreach($maps as $map)
		@if(!empty($downloadable))
			<div class="print-item px-4 py-6" data-elem="{{$map->id}}">@endif
				<div class="zoomable-item relative w-full border-emerald-800 border-2 rounded-lg cursor-pointer break-after-page flex flex-col items-center justify-center"
				     data-elem="{{$map->id}}">
{{--					@if(!empty($downloadable))--}}
{{--						<div class="absolute bg-white scale-50 -left-10 md:scale-90 md:left-1/2 md:-translate-x-1/2 -top-5 px-2">--}}
{{--							<x-svg-logo />--}}
{{--						</div>--}}
{{--					@else--}}
						<img alt="Logo"
						     class="{{!empty($downloadable) ? 'w-24 lg:w-32' : 'lg:w-32 w-24'}} print:w-28 bg-white absolute left-5 print:left-1/2 print:-translate-x-1/2 top-0 transform -translate-y-1/2 px-2"
						     src="{{common_media_path('daily-adin-logo.png')}}" style="color: transparent;">
{{--					@endif--}}
					<div class="{{!empty($downloadable) ? 'text-lg -translate-y-5 md:-translate-y-6 scale-50 md:scale-100 -right-6 md:right-5' : 'hidden text-sm -translate-y-1/2'}} print:block bg-white absolute right-5 top-0 transform px-2">{{convert_date_en_to_bn(date($date))}}</div>
					<div class="px-3 md:px-4 py-6">
						<img src="{{!empty($map->attachment_path) ? cropped_media_path($map->attachment_path) : route('mapView', ['id' => $map->id])}}"
						     alt="Image {{$loop->index}}"
						     class="max-w-full max-h-full object-contain print:max-h-[85vh]">
						
						<div class="text-center text-xs border-t-[2px] pt-2 mt-2">
							<p>ভারপ্রাপ্ত সম্পাদক: মো. সাইদুল ইসলাম সাজু, নির্বাহী সম্পাদক: খন্দকার মোজাম্মেল হক</p>
							<p>
								কপিরাইট © {{convert_date_en_to_bn(date('Y'), 'Y')}}
								দৈনিক এদিন
							</p>
						</div>
					</div>
				</div>
				@if(!empty($downloadable))</div>
		@endif
	@endforeach
</div>

@if(empty($downloadable))
	<div id="tab2"
	     class="hidden tab-content flex-col gap-2 items-center py-6 lg:max-h-[852px] overflow-y-auto space-y-6 print:max-h-full print:py-4 px-3">
		@foreach($maps as $map)
			@if(!empty($map->headline))
				<h1 class="text-2xl">{{$map->headline}}</h1>
			@endif
			
			@if(!empty($map->details))
				<div class="relative w-full border-emerald-800 border-2 rounded-lg cursor-pointer break-after-page flex flex-col items-center justify-center">
					<img alt="Logo"
					     class="lg:w-16 w-24 print:w-16 bg-white absolute left-5 print:left-1/2 print:-translate-x-1/2 top-0 transform -translate-y-1/2 px-2"
					     src="{{common_media_path($settings['logo'])}}" style="color: transparent;">
					<div class="{{!empty($downloadable) ? '' : 'hidden'}} print:block bg-white absolute right-5 top-0 transform -translate-y-1/2 px-2 text-sm">{{convert_date_en_to_bn(date($date))}}</div>
					<div class="px-3 md:px-4 py-6 space-y-3">
						{!! $map->details !!}
						
						<div class="text-center text-xs border-t-[2px] pt-2 mt-2">
							<p>ভারপ্রাপ্ত সম্পাদক: মো. সাইদুল ইসলাম সাজু, নির্বাহী সম্পাদক: খন্দকার মোজাম্মেল হক</p>
							<p>
								কপিরাইট © {{convert_date_en_to_bn(date('Y'), 'Y')}}
								দৈনিক এদিন
							</p>
						</div>
					</div>
				</div>
			@endif
		@endforeach
	</div>
@endif