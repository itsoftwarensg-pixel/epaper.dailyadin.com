@section('title', $settings['site_name'] ?? '')

<x-client-layout>
	@if($settings['ga4_id'])
		<x-slot name="ga4">{{$settings['ga4_id']}}</x-slot>
	@endif
	
	<div class="max-w-screen-xl mx-auto p-4 paper-section">
		<div class="flex gap-2 my-4 justify-center">
			@include('generate.preview')
		</div>
	</div>
	
	@section('custom-js')
		<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
		
		<script>
            const convertNumberToBangla = (number) => {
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
            const formatDateToBengali = (dateString) => {
                // Define Bengali names for days of the week and months
                const daysOfWeek = [
                    "রবিবার", "সোমবার", "মঙ্গলবার", "বুধবার",
                    "বৃহস্পতিবার", "শুক্রবার", "শনিবার"
                ];

                const months = [
                    "জানুয়ারি", "ফেব্রুয়ারি", "মার্চ",
                    "এপ্রিল", "মে", "জুন",
                    "জুলাই", "আগস্ট", "সেপ্টেম্বর",
                    "অক্টোবর", "নভেম্বর", "ডিসেম্বর"
                ];

                // Create a Date object from the input string
                const date = new Date(dateString);

                // Get day of the week, day of the month, month, and year
                const dayOfWeek = daysOfWeek[date.getUTCDay()]; // Get day of the week
                const dayOfMonth = date.getUTCDate(); // Get day of the month
                const month = months[date.getUTCMonth()]; // Get month
                const year = date.getUTCFullYear(); // Get year

                // Return formatted date in Bengali
                return `${dayOfWeek}, ${dayOfMonth} ${month} ${year}`;
            }

            document.addEventListener("DOMContentLoaded", () => {
                const previewItems = document.querySelectorAll('.print-item');
                
                Array.from(previewItems).every((elem, index) => {
                    html2canvas(elem).then(function (canvas) {
                        const anchor = document.createElement("a");
                        document.body.appendChild(anchor);
                        anchor.download = `{{config('app.name')}}_${elem.attributes["data-elem"].value ?? (index + 1)}.jpg`;
                        anchor.href = canvas.toDataURL('image/jpeg');
                        anchor.target = '_blank';
                        anchor.click();
                    });
                    return true;
                });

                function closeWindow() {
                    window.close();
                }

                setTimeout(closeWindow, 10000);
            });
		</script>
	@endsection
</x-client-layout>
