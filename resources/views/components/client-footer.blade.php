<footer class="border-t border-gray-200 bg-[#f5f5f5] print:hidden">
    <div class="mx-auto max-w-[1440px] px-4">
        <div class="grid gap-x-8 gap-y-7 py-7 text-base text-gray-600 sm:grid-cols-2 lg:grid-cols-[1.2fr_1.2fr_0.65fr_0.85fr]">
            <section>
                <h2 class="mb-3 border-b border-gray-200 pb-2 text-lg font-semibold text-black">সম্পাদকীয়</h2>
                <div class="space-y-2">
                    <p><span class="font-semibold text-black">ভারপ্রাপ্ত সম্পাদক:</span> মো. সাইদুল ইসলাম সাজু</p>
                    <p><span class="font-semibold text-black">প্রকাশ:</span> ইউসুফ আলী খান</p>
                    <p>শরীয়তপুর প্রিন্টিং প্রেস ২৮/বি, টয়েনবি সার্কুলার রোড, মতিঝিল-১০০০, ঢাকা থেকে মুদ্রিত</p>
                </div>
            </section>

            <section>
                <h2 class="mb-3 border-b border-gray-200 pb-2 text-lg font-semibold text-black">যোগাযোগ করুন</h2>
                <address class="space-y-2 not-italic">
                    <p>টাওয়ার-এ (২য় তলা), হাউস-১৩, রোড-১৭, বনানী, ঢাকা-১২১৩।</p>
                    <p><span class="font-semibold text-black">কর্পোরেট অফিস</span><br>১৬ টাওয়ার হ্যামলেট, ৩য়, ৭ম, ৮ম, ১৩তম ও ১৪তম তলা<br>কামাল আতাতুর্ক অ্যাভিনিউ, বনানী<br>ঢাকা-১২১৩, বাংলাদেশ</p>
                    <a href="tel:+8802226603352" class="flex items-center gap-2 hover:text-red-700"><svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8.5c0-2 4-4 9-4s9 2 9 4v2l-4 1-1.5-2h-7L7 11.5l-4-1v-2ZM5 17h14M8 14h8M7 20h10"/></svg><span>০২-২২৬৬০৩৩৫২</span></a>
                    <a href="tel:+8801897664656" class="flex items-center gap-2 hover:text-red-700"><svg aria-hidden="true" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 3h4l2 5-2.5 2a16 16 0 0 0 6.5 6.5L16 14l5 2v4a2 2 0 0 1-2 2C9.6 22 2 14.4 2 5a2 2 0 0 1 2-2Z"/></svg><span>০১৮৯৭-৬৬৪৬৫৬</span></a>
                    <p>ইমেইল <a href="mailto:dailyadinbd@gmail.com" class="hover:text-red-700">dailyadinbd@gmail.com</a></p>
                </address>
            </section>

            <nav aria-label="প্রয়োজনীয় লিংক">
                <h2 class="mb-3 border-b border-gray-200 pb-2 text-lg font-semibold text-black">প্রয়োজনীয় লিংক</h2>
                <ul class="space-y-2">
                    <li><a href="https://www.dailyadin.com/#advertisement" class="hover:text-red-700 hover:underline">বিজ্ঞাপন</a></li>
                    <li><a href="https://www.dailyadin.com/#terms-and-conditions" class="hover:text-red-700 hover:underline">নীতি ও শর্ত</a></li>
                    <li><a href="https://www.dailyadin.com/about-us" class="hover:text-red-700 hover:underline">আমাদের সম্পর্কে</a></li>
                    <li><a href="https://www.dailyadin.com/team" class="hover:text-red-700 hover:underline">আমরা</a></li>
                    <li><a href="https://www.dailyadin.com/converter" class="hover:text-red-700 hover:underline">বাংলা কনভার্টার</a></li>
                </ul>
            </nav>

            <section>
                <h2 class="mb-3 border-b border-gray-200 pb-2 text-lg font-semibold text-black">আমাদের সোশ্যাল মিডিয়া</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ([
                        ['https://www.facebook.com/dailyadinbd', 'facebook', 'Facebook'],
                        ['https://x.com/dailyadinbd', 'x', 'X'],
                        ['https://www.youtube.com/@dailyadinbd', 'youtube', 'YouTube'],
                        ['https://www.tiktok.com/@adinbd', 'tiktok', 'TikTok'],
                    ] as [$url, $icon, $label])
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $label }}" class="grid h-11 w-11 place-items-center rounded border border-gray-200 bg-white hover:border-red-500">
                            <img src="{{ asset('assets/' . $icon . '.svg') }}" alt="{{ $label }}" width="22" height="22">
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
    <div class="border-t border-gray-200 bg-[#ececec] py-4">
        <div class="mx-auto flex max-w-[1440px] flex-col gap-1 px-4 text-sm text-gray-600 sm:flex-row sm:justify-between sm:gap-4">
            <p>© স্বত্ব {{ now()->year }}, দৈনিক এদিন</p>
            <p>Design &amp; Developed by <a href="https://northsouthgroup.com/" class="text-green-700 hover:underline">NorthSouth Tech Solutions</a>.</p>
        </div>
    </div>
</footer>

{{-- Previous footer markup:
<footer class="w-full print:hidden">
	<div class="w-full py-12 bg-gray-50">
		<div class="container px-4 mx-auto max-w-[1300px]">
			<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-[30px] items-start">
				<div class="flex flex-col gap-[20px]">
					<div class="flex flex-col space-y-4">
						<p class="text-lg text-black font-semibold mb-0">ভারপ্রাপ্ত সম্পাদক: মো. সাইদুল ইসলাম সাজু<br>নির্বাহী সম্পাদক: খন্দকার মোজাম্মেল হক
						</p>
						<p class="text-md text-textGray font-normal">শরীয়তপুর প্রিন্টিং প্রেস ২৮/বি, টয়েনলি সার্কুলার রোড, মতিঝিল-১০০০, ঢাকা থেকে মুদ্রিত</p>
					</div>
				</div>
				<div class="flex flex-col gap-[20px]">
					<p class="w-fit text-xl border-b rounded-[3px] border-[#BABABA] mb-3">যোগাযোগ করুন</p>
					<div class="flex flex-col space-y-3">
						<p class="text-lg text-textGray font-normal">টাওয়ার-এ (২য় তলা), হাউস-১৩, রোড-১৭, বনানী, ঢাকা-১২১৩।</p>
						<p class="flex gap-2 items-center text-lg text-textGray font-normal">
							<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 256 256" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
								<path d="M231.59,90.13h0C175.44,34,80.56,34,24.41,90.13c-20,20-21.92,49.49-4.69,71.71A16,16,0,0,0,32.35,168a15.8,15.8,0,0,0,5.75-1.08l49-17.37.29-.11a16,16,0,0,0,9.75-11.73l5.9-29.52a76.52,76.52,0,0,1,49.68-.11h0l6.21,29.75a16,16,0,0,0,9.72,11.59l.29.11,49,17.39a16,16,0,0,0,18.38-5.06C253.51,139.62,251.58,110.13,231.59,90.13ZM223.67,152l-.3-.12-48.82-17.33-6.21-29.74A16,16,0,0,0,158,93a92.56,92.56,0,0,0-60.34.13,16,16,0,0,0-10.32,12l-5.9,29.51L32.63,151.86c-.1,0-.17.13-.27.17-12.33-15.91-11-36.23,3.36-50.58,25-25,58.65-37.53,92.28-37.53s67.27,12.51,92.28,37.53C234.61,115.8,236,136.12,223.67,152Zm.32,48a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,200Z"></path>
							</svg>
							০২-২২৬৬০৩৩৫২
						</p>
						<p class="flex gap-2 items-center text-lg text-textGray font-normal">
							<svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 16 16" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg">
								<path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"></path>
							</svg>
							০১৮৯৭-৬৬৪৬৫৬
						</p>
						<p class="text-lg text-textGray font-normal">ইমেইল :<!-- -->
							<a class="hover:text-black" href="mailto:dailyadinbd@gmail.com">dailyadinbd@gmail.com</a>
						</p>
					</div>
				</div>
				<div class="flex flex-col gap-[20px]">
					<p class="w-fit text-xl border-b rounded-[3px] border-[#BABABA] mb-3">লিঙ্ক</p>
					<div class="flex flex-col space-y-3">
						<a class="text-lg text-textGray font-normal hover:text-black" href="#advertisement">বিজ্ঞাপন</a>
						<a class="text-lg text-textGray font-normal hover:text-black" href="#terms-and-conditions">নীতি ও শর্ত</a>
						<a class="text-lg text-textGray font-normal hover:text-black" href="#newsletter">নিউজলেটার</a>
						<a class="text-lg text-textGray font-normal hover:text-black" href="#about-us">আমাদের সম্পর্কে</a>
					</div>
				</div>
				<div class="flex flex-col gap-[20px]">
					<p class="w-fit text-xl border-b rounded-[3px] border-[#BABABA] mb-3">আমাদের সোশ্যাল মিডিয়া</p>
					<div class="flex items-center gap-[10px]">
						<a target="_blank" class="bg-white p-[10px] rounded hover:scale-105 transition-transform" href="https://www.facebook.com/dailyadin/?ref=waios.fb_links_xma_control">
							<img alt="facebook" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" style="color:transparent" src="https://dailyadin.com/_next/static/media/facebook.d13161dc.svg">
						</a>
						<a target="_blank" class="bg-white p-[10px] rounded hover:scale-105 transition-transform" href="https://www.youtube.com/@dailyadinbd">
							<img alt="youtube" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" style="color:transparent" src="https://dailyadin.com/_next/static/media/youtube.ea23a6f8.svg">
						</a>
						<a target="_blank" class="bg-white p-[10px] rounded hover:scale-105 transition-transform" href="https://www.tiktok.com/@adinbd?_r=1&amp;_t=ZS-92gEDUTEwkL">
							<img alt="tiktok" loading="lazy" width="24" height="24" decoding="async" data-nimg="1" style="color:transparent" src="https://dailyadin.com/_next/static/media/tiktok.c9bdc3c3.svg">
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="w-full py-6 bg-gray-100">
		<div class="container px-4 mx-auto max-w-[1300px]">
			<div class="flex flex-col md:flex-row justify-between items-center gap-4">
				<p class="text-md font-normal text-textGray">© স্বত্ব <!-- -->২০২৬<!-- --> , দৈনিক এদিন</p>
				<p class="text-md font-normal text-textGray">Design &amp; Developed by
					<a href="http://www.bongosoftbd.com/" class="text-green-600 hover:underline pl-1">Bongosoft Ltd</a>.
				</p>
			</div>
		</div>
	</div>
</footer>
--}}
