<link rel="stylesheet" href="{{ asset('modules/sst/vendor/flatpickr/flatpickr.min.css') }}">
<style>
    /* Tema Blanco SST unificado para todos los selectores de Fecha y Hora */
    .flatpickr-calendar {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 1rem !important;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.14), 0 8px 10px -6px rgba(15, 23, 42, 0.08) !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
        z-index: 99999 !important;
        color-scheme: light !important;
        overflow: hidden;
    }
    .flatpickr-calendar.arrowTop:before,
    .flatpickr-calendar.arrowTop:after {
        border-bottom-color: #ffffff !important;
    }
    .flatpickr-calendar.arrowBottom:before,
    .flatpickr-calendar.arrowBottom:after {
        border-top-color: #ffffff !important;
    }
    .flatpickr-months {
        background: #ffffff !important;
        padding: 8px 6px 4px !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .flatpickr-months .flatpickr-month {
        background: #ffffff !important;
        color: #0f172a !important;
        fill: #0f172a !important;
        height: 32px !important;
    }
    .flatpickr-current-month {
        font-size: 0.875rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        padding-top: 2px !important;
    }
    .flatpickr-current-month .flatpickr-monthDropdown-months {
        background: #ffffff !important;
        color: #0f172a !important;
        font-weight: 800 !important;
        border-radius: 0.5rem !important;
    }
    .flatpickr-current-month input.cur-year {
        color: #0f172a !important;
        font-weight: 800 !important;
    }
    .flatpickr-months .flatpickr-prev-month,
    .flatpickr-months .flatpickr-next-month {
        color: #475569 !important;
        fill: #475569 !important;
        border-radius: 0.5rem !important;
        padding: 6px !important;
    }
    .flatpickr-months .flatpickr-prev-month:hover,
    .flatpickr-months .flatpickr-next-month:hover {
        background: #f0fdf4 !important;
        color: #39A900 !important;
    }
    .flatpickr-months .flatpickr-prev-month:hover svg,
    .flatpickr-months .flatpickr-next-month:hover svg {
        fill: #39A900 !important;
    }
    .flatpickr-weekdays,
    span.flatpickr-weekday {
        background: #ffffff !important;
        color: #64748b !important;
        font-weight: 700 !important;
        font-size: 0.7rem !important;
    }
    .flatpickr-days,
    .dayContainer {
        background: #ffffff !important;
    }
    .flatpickr-day {
        color: #1e293b !important;
        font-weight: 600 !important;
        font-size: 0.78rem !important;
        border-radius: 0.6rem !important;
    }
    .flatpickr-day:hover,
    .flatpickr-day:focus {
        background: #ecfdf5 !important;
        border-color: #a7f3d0 !important;
        color: #065f46 !important;
    }
    .flatpickr-day.today {
        border-color: #39A900 !important;
        color: #2d8500 !important;
        font-weight: 800 !important;
    }
    .flatpickr-day.today:hover {
        background: #dcfce7 !important;
        color: #14532d !important;
    }
    .flatpickr-day.selected,
    .flatpickr-day.selected:hover,
    .flatpickr-day.selected:focus {
        background: #39A900 !important;
        border-color: #39A900 !important;
        color: #ffffff !important;
        font-weight: 800 !important;
    }
    .flatpickr-day.flatpickr-disabled,
    .flatpickr-day.flatpickr-disabled:hover,
    .flatpickr-day.prevMonthDay,
    .flatpickr-day.nextMonthDay {
        color: #cbd5e1 !important;
        background: transparent !important;
        border-color: transparent !important;
    }
    .flatpickr-time {
        background: #ffffff !important;
        border-top: 1px solid #f1f5f9 !important;
        height: 44px !important;
        max-height: 44px !important;
        line-height: 44px !important;
    }
    .flatpickr-time input,
    .flatpickr-time .flatpickr-am-pm {
        background: #ffffff !important;
        color: #0f172a !important;
        font-weight: 700 !important;
        font-size: 0.85rem !important;
    }
    .flatpickr-time input:hover,
    .flatpickr-time .flatpickr-am-pm:hover,
    .flatpickr-time input:focus,
    .flatpickr-time .flatpickr-am-pm:focus {
        background: #f0fdf4 !important;
        color: #2d8500 !important;
    }
    .flatpickr-time .flatpickr-time-separator {
        color: #475569 !important;
        font-weight: 800 !important;
    }
    .sst-fp-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }
    .sst-fp-btn-clear {
        font-size: 0.72rem;
        font-weight: 700;
        color: #64748b;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.3rem 0.65rem;
        cursor: pointer;
    }
    .sst-fp-btn-clear:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    .sst-fp-btn-done {
        font-size: 0.72rem;
        font-weight: 700;
        color: #ffffff;
        background: #39A900;
        border: 1px solid #39A900;
        border-radius: 0.5rem;
        padding: 0.3rem 0.75rem;
        cursor: pointer;
    }
    .sst-fp-btn-done:hover {
        background: #2d8500;
    }
    .sst-fp-date-input,
    .sst-fp-datetime-input {
        padding-right: 2.35rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2339A900' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='4' width='18' height='18' rx='2' ry='2'/%3E%3Cline x1='16' y1='2' x2='16' y2='6'/%3E%3Cline x1='8' y1='2' x2='8' y2='6'/%3E%3Cline x1='3' y1='10' x2='21' y2='10'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.7rem center !important;
        background-size: 15px 15px !important;
    }
    .sst-fp-time-input {
        padding-right: 2.35rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23334155' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='10'/%3E%3Cpolyline points='12 6 12 12 16 14'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 0.7rem center !important;
        background-size: 15px 15px !important;
    }
</style>
