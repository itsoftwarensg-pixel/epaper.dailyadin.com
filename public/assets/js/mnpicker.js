/**
 * MNPicker - A Bengali Date Picker Library
 * Version: 1.0.0
 * Author: Abdullah Al Mamun
 * License: MIT
 */

const banglaNumbers = ["০", "১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯"]
const monthsBn = [
    "জানুয়ারি",
    "ফেব্রুয়ারি",
    "মার্চ",
    "এপ্রিল",
    "মে",
    "জুন",
    "জুলাই",
    "আগস্ট",
    "সেপ্টেম্বর",
    "অক্টোবর",
    "নভেম্বর",
    "ডিসেম্বর",
]

function toBanglaNumber(num) {
    return num
        .toString()
        .split("")
        .map((n) => banglaNumbers[n])
        .join("")
}

function mnpicker(selector, options = {}) {
    const element = document.querySelector(selector)
    if (!element) return

    // Default options
    const config = {
        maxDate: null,
        minDate: null,
        dateFormat: "Y-m-d",
        defaultDate: new Date(),
        disableMobile: false,
        selectedBgColor: "#1f2937",
        selectedTextColor: "#fff",
        onChange: null,
        ...options,
    }

    let currentDate = new Date(config.defaultDate)
    let selectedDate = new Date(config.defaultDate)
    let isOpen = false

    // Create calendar HTML
    function createCalendar() {
        const calendar = document.createElement("div")
        calendar.className = "mnpicker-calendar"
        calendar.innerHTML = `
            <div class="mnpicker-header">
                <button type="button" class="mnpicker-nav-btn mnpicker-prev">‹</button>
                <div class="mnpicker-selects">
                    <select class="mnpicker-month-select"></select>
                    <select class="mnpicker-year-select"></select>
                </div>
                <button type="button" class="mnpicker-nav-btn mnpicker-next">›</button>
            </div>
            <div class="mnpicker-days-header">
                <div>রবি</div><div>সোম</div><div>মঙ্গল</div><div>বুধ</div><div>বৃহ</div><div>শুক্র</div><div>শনি</div>
            </div>
            <div class="mnpicker-days-grid"></div>
        `

        // Add styles
        const style = document.createElement("style")
        style.textContent = `
            .mnpicker-calendar {
                position: absolute;
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
                padding: 16px;
                width: 320px;
                font-family: inherit;
                z-index: 1000;
                display: none;
            }
            
            .mnpicker-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 16px;
                gap: 12px;
            }
            
            .mnpicker-selects {
                display: flex;
                gap: 8px;
                flex: 1;
                justify-content: center;
            }
            
            .mnpicker-month-select,
            .mnpicker-year-select {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                padding: 8px 12px;
                font-family: inherit;
                font-size: 14px;
                min-width: 100px;
                text-align: center;
            }
            
            .mnpicker-nav-btn {
                background: #f8fafc;
                border: 1px solid #e2e8f0;
                border-radius: 8px;
                width: 32px;
                height: 32px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 18px;
                color: #64748b;
            }
            
            .mnpicker-nav-btn:hover {
                background: #e2e8f0;
            }
            
            .mnpicker-days-header {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 4px;
                margin-bottom: 8px;
            }
            
            .mnpicker-days-header > div {
                text-align: center;
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
                padding: 8px 4px;
            }
            
            .mnpicker-days-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                gap: 4px;
            }
            
            .mnpicker-day {
                aspect-ratio: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                border-radius: 8px;
                font-size: 14px;
                transition: all 0.2s;
                border: 1px solid transparent;
            }
            
            .mnpicker-day:hover {
                background: #f1f5f9;
            }
            
            .mnpicker-day.selected {
                background: ${config.selectedBgColor};
                color: ${config.selectedTextColor};
            }
            
            .mnpicker-day.other-month {
                color: #cbd5e1;
            }
            
            .mnpicker-day.disabled {
                color: #e2e8f0;
                cursor: not-allowed;
            }
            
            .mnpicker-day.today {
                border-color: ${config.selectedBgColor};
                font-weight: 600;
            }
        `

        if (!document.querySelector("#mnpicker-styles")) {
            style.id = "mnpicker-styles"
            document.head.appendChild(style)
        }

        return calendar
    }

    // Populate month select
    function populateMonthSelect(monthSelect) {
        monthSelect.innerHTML = ""
        monthsBn.forEach((month, index) => {
            const option = document.createElement("option")
            option.value = index
            option.textContent = month
            monthSelect.appendChild(option)
        })
        monthSelect.value = currentDate.getMonth()
    }

    // Populate year select
    function populateYearSelect(yearSelect) {
        yearSelect.innerHTML = ""
        const currentYear = new Date().getFullYear()
        const minYear = config.minDate ? config.minDate.getFullYear() : currentYear - 100
        const maxYear = config.maxDate ? config.maxDate.getFullYear() : currentYear + 10

        for (let year = minYear; year <= maxYear; year++) {
            const option = document.createElement("option")
            option.value = year
            option.textContent = toBanglaNumber(year)
            yearSelect.appendChild(option)
        }
        yearSelect.value = currentDate.getFullYear()
    }

    // Render calendar days
    function renderDays(daysGrid) {
        daysGrid.innerHTML = ""

        const year = currentDate.getFullYear()
        const month = currentDate.getMonth()
        const firstDay = new Date(year, month, 1)
        const lastDay = new Date(year, month + 1, 0)
        const startDate = new Date(firstDay)
        startDate.setDate(startDate.getDate() - firstDay.getDay())

        const today = new Date()

        for (let i = 0; i < 42; i++) {
            const cellDate = new Date(startDate)
            cellDate.setDate(startDate.getDate() + i)

            const dayElement = document.createElement("div")
            dayElement.className = "mnpicker-day"
            dayElement.textContent = toBanglaNumber(cellDate.getDate())

            // Add classes
            if (cellDate.getMonth() !== month) {
                dayElement.classList.add("other-month")
            }

            if (cellDate.toDateString() === today.toDateString()) {
                dayElement.classList.add("today")
            }

            if (cellDate.toDateString() === selectedDate.toDateString()) {
                dayElement.classList.add("selected")
            }

            // Check if date is disabled
            const isDisabled = (config.minDate && cellDate < config.minDate) || (config.maxDate && cellDate > config.maxDate)

            if (isDisabled) {
                dayElement.classList.add("disabled")
            } else {
                dayElement.addEventListener("click", () => {
                    selectedDate = new Date(cellDate)
                    updateInput()
                    if (config.onChange) {
                        const dateStr = formatDate(selectedDate)
                        config.onChange([selectedDate], dateStr, {selectedDate})
                    }
                    closeCalendar()
                })
            }

            daysGrid.appendChild(dayElement)
        }
    }

    // Format date according to config
    function formatDate(date) {
        const year = date.getFullYear()
        const month = String(date.getMonth() + 1).padStart(2, "0")
        const day = String(date.getDate()).padStart(2, "0")

        return config.dateFormat.replace("Y", year).replace("m", month).replace("d", day)
    }

    // Update input value
    function updateInput() {
        // Set the actual value for API (standard format)
        element.value = formatDate(selectedDate)

        // Display Bengali formatted date in the input field
        const day = toBanglaNumber(selectedDate.getDate())
        const month = monthsBn[selectedDate.getMonth()]
        const year = toBanglaNumber(selectedDate.getFullYear())

        // Create a display span or update input display text
        if (element.type === "text") {
            // Store the actual value as a data attribute
            element.setAttribute("data-value", formatDate(selectedDate))
            // Show Bengali text in the input
            element.value = `${day} ${month}, ${year}`
        }
    }

    function positionCalendar(calendar) {
        const rect = element.getBoundingClientRect()
        const calendarWidth = 320
        const calendarHeight = 400
        const viewportWidth = window.innerWidth
        const viewportHeight = window.innerHeight
        const scrollX = window.scrollX
        const scrollY = window.scrollY

        // Vertical positioning
        const spaceBelow = viewportHeight - rect.bottom
        const spaceAbove = rect.top

        let top
        if (spaceBelow >= calendarHeight || spaceBelow >= spaceAbove) {
            top = rect.bottom + scrollY + 4
        } else {
            top = rect.top + scrollY - calendarHeight - 4
        }

        // Horizontal positioning with dynamic adjustment
        let left = rect.left + scrollX

        // Check if calendar would overflow on the right
        if (left + calendarWidth > viewportWidth) {
            // Position to the left of the overflow
            left = viewportWidth - calendarWidth - 10
        }

        // Check if calendar would overflow on the left
        if (left < 10) {
            left = 10
        }

        // If input is very close to the right edge, align calendar to the right of input
        if (rect.right + calendarWidth > viewportWidth && rect.left - calendarWidth >= 10) {
            left = rect.right + scrollX - calendarWidth
        }

        calendar.style.top = top + "px"
        calendar.style.left = left + "px"
    }

    // Open calendar
    function openCalendar() {
        if (isOpen) return

        const calendar = createCalendar()
        document.body.appendChild(calendar)

        const monthSelect = calendar.querySelector(".mnpicker-month-select")
        const yearSelect = calendar.querySelector(".mnpicker-year-select")
        const daysGrid = calendar.querySelector(".mnpicker-days-grid")
        const prevBtn = calendar.querySelector(".mnpicker-prev")
        const nextBtn = calendar.querySelector(".mnpicker-next")

        populateMonthSelect(monthSelect)
        populateYearSelect(yearSelect)
        renderDays(daysGrid)

        // Event listeners
        monthSelect.addEventListener("change", () => {
            currentDate.setMonth(Number.parseInt(monthSelect.value))
            renderDays(daysGrid)
        })

        yearSelect.addEventListener("change", () => {
            currentDate.setFullYear(Number.parseInt(yearSelect.value))
            renderDays(daysGrid)
        })

        prevBtn.addEventListener("click", () => {
            currentDate.setMonth(currentDate.getMonth() - 1)
            monthSelect.value = currentDate.getMonth()
            yearSelect.value = currentDate.getFullYear()
            renderDays(daysGrid)
        })

        nextBtn.addEventListener("click", () => {
            currentDate.setMonth(currentDate.getMonth() + 1)
            monthSelect.value = currentDate.getMonth()
            yearSelect.value = currentDate.getFullYear()
            renderDays(daysGrid)
        })

        positionCalendar(calendar)
        calendar.style.display = "block"
        isOpen = true

        // Close on outside click
        setTimeout(() => {
            document.addEventListener("click", handleOutsideClick)
        }, 0)
    }

    // Close calendar
    function closeCalendar() {
        const calendar = document.querySelector(".mnpicker-calendar")
        if (calendar) {
            calendar.remove()
        }
        isOpen = false
        document.removeEventListener("click", handleOutsideClick)
    }

    // Handle outside click
    function handleOutsideClick(e) {
        if (!e.target.closest(".mnpicker-calendar") && e.target !== element) {
            closeCalendar()
        }
    }

    // Initialize
    element.addEventListener("click", openCalendar)
    element.addEventListener("focus", openCalendar)

    // Handle input changes to maintain Bengali display
    element.addEventListener("blur", () => {
        if (element.getAttribute("data-value")) {
            updateInput() // Refresh Bengali display
        }
    })

    updateInput()

    return {
        input: element,
        selectedDate,
        open: openCalendar,
        close: closeCalendar,
        setDate: (date) => {
            selectedDate = new Date(date)
            currentDate = new Date(date)
            updateInput()
        },
        setValue: (date) => {
            selectedDate = new Date(date)
            currentDate = new Date(date)
            updateInput()
        },
        getValue: () => {
            return element.getAttribute("data-value") || formatDate(selectedDate)
        },
        getDisplayValue: () => {
            const day = toBanglaNumber(selectedDate.getDate())
            const month = monthsBn[selectedDate.getMonth()]
            const year = toBanglaNumber(selectedDate.getFullYear())
            return `${day} ${month}, ${year}`
        },
        getSelectedDate: () => {
            return new Date(selectedDate)
        },
        formatDate: (date) => {
            const selectedDate = new Date(date);

            // Display Bengali formatted date in the input field
            const day = toBanglaNumber(selectedDate.getDate());
            const month = monthsBn[selectedDate.getMonth()];
            const year = toBanglaNumber(selectedDate.getFullYear());

            return `${day} ${month}, ${year}`;
        },
    }
}
