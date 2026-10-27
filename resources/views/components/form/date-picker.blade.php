@props([
    'name',
    'id' => null,
    'label' => '',
    'value' => '',
    'placeholder' => 'Select date',
    'req' => false,
    'col' => 'col-span-12 md:col-span-6',

    // Flatpickr specific options
    'enableTime' => false,
    'noCalendar' => false,
    'dateFormat' => 'Y-m-d',
    'time24hr' => false,
])

@php
    $dotName = str_replace(['[', ']'], ['.', ''], $name);
    // Add uniqid() to ensure Create and Edit modals don't share the same ID
    $id = $id ?? str_replace(['[', ']'], ['_', ''], $name) . '_' . uniqid();
    $val = old($dotName, $value);

    // Yoola error class handling
    $hasError = $errors->has($dotName);
    $errorClass = $hasError ? '!border-red-500' : 'border-[#E2E6EA]';

    // Determine icon based on whether it's a time-only picker
    $iconClass = $noCalendar ? 'fa-clock' : 'fa-calendar-days';
@endphp

<div class="{{ $col }} space-y-2 mb-3">
    @if ($label)
        <label for="{{ $id }}"
            class="block text-[14px] md:text-base font-medium text-[#8D9BAD] uppercase tracking-[-0.02em]">
            {{ __($label) }}
            @if ($req)
                <span class="text-[#EF4444] not-italic">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input id="{{ $id }}" name="{{ $name }}" type="text" placeholder="{{ __($placeholder) }}"
            value="{{ $val }}"
            class="yoola-date-picker w-full h-[42px] md:h-12 px-4 rounded-xl border bg-[#F1F3F5] text-[#4A5568] text-[15px] focus:outline-none focus:bg-white focus:border-[#FF6A00] transition-all {{ $errorClass }}"
            data-enable-time="{{ $enableTime ? 'true' : 'false' }}"
            data-no-calendar="{{ $noCalendar ? 'true' : 'false' }}" data-date-format="{{ $dateFormat }}"
            data-time-24hr="{{ $time24hr ? 'true' : 'false' }}" {{ $req ? 'required' : '' }} {{ $attributes }}>

        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#8D9BAD] pointer-events-none">
            <i class="fa-regular {{ $iconClass }}"></i>
        </span>
    </div>

    <x-input-error :messages="$errors->get($dotName)" class="mt-1" />
</div>

@once
    @push('styles')
        <!-- Flatpickr Core CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

        <style>
            /* Yoola Custom Flatpickr Theme */
            .flatpickr-day.selected {
                background: #FF6A00;
                -webkit-box-shadow: none;
                box-shadow: none;
                color: #fff;
                border-color: #FF6A00;
            }

            .flatpickr-months {
                display: -webkit-box;
                display: -webkit-flex;
                display: -ms-flexbox;
                display: flex;
                padding-bottom: 12px;
            }

            .flatpickr-months .flatpickr-prev-month,
            .flatpickr-months .flatpickr-next-month {
                top: 12px;
            }

            .flatpickr-months .flatpickr-prev-month svg,
            .flatpickr-months .flatpickr-next-month svg {
                top: 12px;
                fill: #FF6A00;
                width: 16px;
                height: 16px;
            }

            .numInputWrapper:hover,
            .flatpickr-current-month .flatpickr-monthDropdown-months:hover {
                background: rgba(0, 0, 0, 0.05);
                color: #000;
            }

            .flatpickr-current-month {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .numInputWrapper,
            .flatpickr-current-month .flatpickr-monthDropdown-months {
                background: #FF6A00;
                border: 1px solid #FF6A00;
                color: #fff;
                border-radius: 8px;
                overflow: hidden;
                transition: .2s linear;
                font-size: 16px;
                height: 25px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .flatpickr-time input {
                width: 70px;
                height: 38px;
                border-radius: 8px;
                border: 1px solid transparent !important;
                background: #FF6A00;
                font-size: 15px;
                text-align: center;
                transition: 0.2s;
                color: #fff;
            }

            .flatpickr-time input:focus {
                color: #000;
            }

            .flatpickr-time input:hover {
                background: #eeeeee00;
                border: #dddddd00;
                color: #000;
            }

            .flatpickr-calendar.hasTime .flatpickr-time {
                border-top: 1px solid #e6e6e600;
            }

            .flatpickr-calendar.noCalendar.hasTime .flatpickr-time {
                height: auto;
                gap: 5px;
            }

            .flatpickr-am-pm {
                padding: 1px 10px;
                border-radius: 8px;
            }

            .flatpickr-day.today:hover,
            .flatpickr-day.today:focus {
                border-color: #FF6A00;
                background: #FFFBEB;
                color: #FF6A00;
            }

            .flatpickr-day.inRange,
            .flatpickr-day.prevMonthDay.inRange,
            .flatpickr-day.nextMonthDay.inRange,
            .flatpickr-day.today.inRange,
            .flatpickr-day.prevMonthDay.today.inRange,
            .flatpickr-day.nextMonthDay.today.inRange,
            .flatpickr-day:hover,
            .flatpickr-day.prevMonthDay:hover,
            .flatpickr-day.nextMonthDay:hover,
            .flatpickr-day:focus,
            .flatpickr-day.prevMonthDay:focus,
            .flatpickr-day.nextMonthDay:focus {
                cursor: pointer;
                outline: 0;
                border-color: #fbbe2400;
                background: #FFFBEB;
                color: #FF6A00;
            }

            .flatpickr-day.selected,
            .flatpickr-day.startRange,
            .flatpickr-day.endRange,
            .flatpickr-day.selected.inRange,
            .flatpickr-day.startRange.inRange,
            .flatpickr-day.endRange.inRange,
            .flatpickr-day.selected:focus,
            .flatpickr-day.startRange:focus,
            .flatpickr-day.endRange:focus,
            .flatpickr-day.selected:hover,
            .flatpickr-day.startRange:hover,
            .flatpickr-day.endRange:hover,
            .flatpickr-day.selected.prevMonthDay,
            .flatpickr-day.startRange.prevMonthDay,
            .flatpickr-day.endRange.prevMonthDay,
            .flatpickr-day.selected.nextMonthDay,
            .flatpickr-day.startRange.nextMonthDay,
            .flatpickr-day.endRange.nextMonthDay {
                background: #FF6A00;
                -webkit-box-shadow: none;
                box-shadow: none;
                color: #fff;
                border-color: #FF6A00;
            }

            .flatpickr-day.today {
                border-color: #FF6A00;
            }

            .flatpickr-calendar.arrowTop:before {
                border-bottom-color: #FF6A00;
            }

            .flatpickr-calendar {
                border: 1px solid #FF6A00;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
                padding: 10px;
                width: max-content !important;
            }

            .flatpickr-current-month {
                padding: 4.48px 0 0 0;
            }

            .flatpickr-calendar {
                border: 1px solid #FF6A00;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
                padding: 10px;
                width: max-content !important;
                z-index: 9999 !important;
                /* Add this line to keep it above the modal */
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                // Function to initialize a single date picker
                function initFlatpickr(picker) {
                    // Prevent initializing the same input twice
                    if (picker._flatpickr) return;

                    const enableTime = picker.dataset.enableTime === 'true';
                    const noCalendar = picker.dataset.noCalendar === 'true';
                    const time24hr = picker.dataset.time24hr === 'true';

                    // FIX: Translate PHP format (g, A) to Flatpickr format (h, K) so you can use g:i A
                    let dateFormat = picker.dataset.dateFormat;
                    dateFormat = dateFormat.replace(/g/g, 'h'); // PHP unpadded 12h -> Flatpickr 12h
                    dateFormat = dateFormat.replace(/A/g, 'K'); // PHP AM/PM -> Flatpickr AM/PM

                    flatpickr(picker, {
                        enableTime: enableTime,
                        noCalendar: noCalendar,
                        dateFormat: dateFormat, // Now Flatpickr understands it!
                        time_24hr: time24hr,
                        disableMobile: true,

                        onOpen: function(selectedDates, dateStr, instance) {
                            setTimeout(() => {
                                instance._positionCalendar();
                            }, 10);
                        },

                        onChange: function(selectedDates, dateStr, instance) {
                            picker.classList.remove('!border-red-500');
                        }
                    });
                }

                // 1. Initialize all date pickers that are on the page right now
                document.querySelectorAll('.yoola-date-picker').forEach(initFlatpickr);

                // 2. Set up an Observer to watch for AJAX/Dynamic content (Edit Modal)
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        mutation.addedNodes.forEach((node) => {
                            if (node.nodeType === 1) { // If the added node is an HTML element
                                if (node.classList.contains('yoola-date-picker')) {
                                    initFlatpickr(node);
                                }
                                const pickers = node.querySelectorAll('.yoola-date-picker');
                                pickers.forEach(initFlatpickr);
                            }
                        });
                    });
                });

                // Start watching the whole body for new modals being injected
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
            });
        </script>
    @endpush
@endonce
