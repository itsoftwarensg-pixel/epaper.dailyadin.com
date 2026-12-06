<div class="max-w-7xl mx-auto mb-4 px-4 sm:px-6 lg:px-8"
     x-data="{ show: true, timer: 5 }"
     x-init="let interval = setInterval(() => { if (timer > 0) { timer--; } }, 1000); setTimeout(() => { show = false; clearInterval(interval); }, 5000);"
     x-show="show">
	<div
		role="alert"
		class="relative flex justify-between items-center w-full px-4 py-4 text-base text-white bg-gray-900 rounded-lg font-regular"
		data-dismissible="alert"
	>
		<div class="mr-12">{{$slot}}</div>
		
		<div class="flex items-center gap-2">
			<p class="text-xs text-white">Closing in <span x-text="timer"></span>s</p>
			
			<button
				@click="show = false"
				data-dismissible-target="alert"
				class="size-8 select-none rounded-lg text-center align-middle font-sans text-xs font-medium uppercase text-white transition-all hover:bg-white/10 active:bg-white/30 disabled:pointer-events-none disabled:opacity-50 disabled:shadow-none"
				type="button"
			>
				<svg
					xmlns="http://www.w3.org/2000/svg"
					fill="none"
					viewBox="0 0 24 24"
					stroke="currentColor"
					class="w-6 h-6"
					stroke-width="2">
					<path
						stroke-linecap="round"
						stroke-linejoin="round"
						d="M6 18L18 6M6 6l12 12"
					></path>
				</svg>
			</button>
		</div>
	
	</div>
</div>