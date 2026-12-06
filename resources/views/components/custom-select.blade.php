<div class="custom-select-wrapper {{ $class }}">
	@if($label)
		<label class="block text-sm font-medium text-gray-700 mb-2">
			{{ $label }}
			@if($required)
				<span class="text-red-500">*</span>
			@endif
		</label>
	@endif
	
	<div class="custom-select relative w-full" data-placeholder="{{ $placeholder }}" data-name="{{ $name }}">
		<!-- Hidden Input for Form Submission -->
		<input type="hidden" name="{{ $name }}" value="{{ $value }}" class="select-input" id="{{ $id }}">
		
		<!-- Select Button -->
		<button type="button" class="select-button relative w-full bg-white border rounded-md px-4 py-1.5 text-left shadow-sm hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 ease-in-out">
            <span class="select-text block truncate {{ $value && isset($options[$value]) ? 'text-gray-900' : 'text-gray-500' }}">
                @if($value && isset($options[$value]))
		            {{ $options[$value] }}
	            @else
		            {{ $placeholder }}
	            @endif
            </span> <span class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                <svg class="chevron h-5 w-5 text-gray-400 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </span>
		</button>
		
		<!-- Dropdown Menu -->
		<div class="select-dropdown absolute z-20 w-full mt-2 bg-white border border-gray-200 rounded-xl shadow-lg max-h-60 overflow-auto opacity-0 invisible transform -translate-y-2 transition-all duration-200 ease-in-out">
			<div class="py-2">
				@foreach($options as $optionValue => $optionLabel)
					<button type="button"
					        class="select-option relative w-full text-left px-4 py-3 hover:bg-gray-50 focus:outline-none focus:bg-gray-50 transition-colors duration-150 text-gray-900 {{ $value == $optionValue ? 'bg-blue-50 text-blue-700' : '' }}"
					        data-value="{{ $optionValue }}">
						<span class="block truncate">{{ $optionLabel }}</span>
						@if($value == $optionValue)
							<span class="checkmark absolute inset-y-0 right-0 flex items-center pr-4">
                                <svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </span>
						@endif
					</button>
				@endforeach
			</div>
		</div>
	</div>
	
	@error($name)
	<p class="mt-2 text-sm text-red-600">{{ $message }}</p>
	@enderror
</div>

@once
	@push('styles')
		<style>
            .select-dropdown.show {
                opacity: 1 !important;
                visibility: visible !important;
                transform: translateY(0) !important;
            }

            .chevron.rotate {
                transform: rotate(180deg);
            }
		</style>
	@endpush
	
	@push('scripts')
		<script>
            document.addEventListener('DOMContentLoaded', function() {
                const selects = document.querySelectorAll('.custom-select');
                let backdrop = document.querySelector('.select-backdrop');

                // Create backdrop if it doesn't exist
                if (!backdrop) {
                    backdrop = document.createElement('div');
                    backdrop.className = 'select-backdrop fixed inset-0 z-10 hidden';
                    document.body.appendChild(backdrop);
                }

                selects.forEach(select => {
                    const button = select.querySelector('.select-button');
                    const dropdown = select.querySelector('.select-dropdown');
                    const chevron = select.querySelector('.chevron');
                    const selectText = select.querySelector('.select-text');
                    const options = select.querySelectorAll('.select-option');
                    const hiddenInput = select.querySelector('.select-input');
                    const placeholder = select.dataset.placeholder;

                    // Toggle dropdown
                    button.addEventListener('click', function() {
                        const isOpen = dropdown.classList.contains('show');

                        // Close all other dropdowns
                        document.querySelectorAll('.select-dropdown.show').forEach(dd => {
                            dd.classList.remove('show');
                        });
                        document.querySelectorAll('.chevron.rotate').forEach(ch => {
                            ch.classList.remove('rotate');
                        });

                        if (!isOpen) {
                            dropdown.classList.add('show');
                            chevron.classList.add('rotate');
                            backdrop.classList.remove('hidden');
                        } else {
                            backdrop.classList.add('hidden');
                        }
                    });

                    // Handle option selection
                    options.forEach(option => {
                        option.addEventListener('click', function() {
                            const value = this.dataset.value;
                            const text = this.querySelector('span').textContent;

                            // Remove previous selection styling
                            options.forEach(opt => {
                                opt.classList.remove('bg-blue-50', 'text-blue-700');
                                const checkmark = opt.querySelector('.checkmark');
                                if (checkmark) checkmark.remove();
                            });

                            // Add selection styling
                            this.classList.add('bg-blue-50', 'text-blue-700');

                            // Add checkmark
                            const checkmark = document.createElement('span');
                            checkmark.className = 'checkmark absolute inset-y-0 right-0 flex items-center pr-4';
                            checkmark.innerHTML = '<svg class="h-4 w-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                            this.appendChild(checkmark);

                            // Update button text and hidden input
                            selectText.textContent = text;
                            selectText.classList.remove('text-gray-500');
                            selectText.classList.add('text-gray-900');
                            hiddenInput.value = value;

                            // Close dropdown
                            dropdown.classList.remove('show');
                            chevron.classList.remove('rotate');
                            backdrop.classList.add('hidden');

                            // Trigger change event
                            hiddenInput.dispatchEvent(new Event('change'));
                        });
                    });
                });

                // Close dropdown when clicking backdrop
                backdrop.addEventListener('click', function() {
                    document.querySelectorAll('.select-dropdown.show').forEach(dropdown => {
                        dropdown.classList.remove('show');
                    });
                    document.querySelectorAll('.chevron.rotate').forEach(chevron => {
                        chevron.classList.remove('rotate');
                    });
                    backdrop.classList.add('hidden');
                });

                // Close dropdown on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        document.querySelectorAll('.select-dropdown.show').forEach(dropdown => {
                            dropdown.classList.remove('show');
                        });
                        document.querySelectorAll('.chevron.rotate').forEach(chevron => {
                            chevron.classList.remove('rotate');
                        });
                        backdrop.classList.add('hidden');
                    }
                });
            });
		</script>
	@endpush
@endonce
