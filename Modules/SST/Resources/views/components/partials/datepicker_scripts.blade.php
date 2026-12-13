<script src="{{ asset('modules/sst/vendor/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ asset('modules/sst/vendor/flatpickr/es.js') }}"></script>
<script>
    (function () {
        if (window.__sstDatePickerInitialized) return;
        window.__sstDatePickerInitialized = true;

        const nativeValueDesc = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');

        function parseLocalDateTime(str, isTimeOnly) {
            if (!str || typeof str !== 'string') return null;
            const trimmed = str.trim();
            if (!trimmed) return null;

            if (isTimeOnly) {
                const tm = trimmed.match(/^(\d{1,2}):(\d{2})/);
                if (!tm) return trimmed;
                const d = new Date();
                d.setHours(Number(tm[1]), Number(tm[2]), 0, 0);
                return d;
            }

            const m = trimmed.match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2})(?::(\d{2}))?)?/);
            if (m) {
                return new Date(
                    Number(m[1]),
                    Number(m[2]) - 1,
                    Number(m[3]),
                    Number(m[4] || 0),
                    Number(m[5] || 0),
                    Number(m[6] || 0)
                );
            }

            return trimmed;
        }

        function buildFooterBar(fp, inputType, isRequired, origEl) {
            if (!fp || !fp.calendarContainer || fp.calendarContainer.querySelector('.sst-fp-footer')) return;

            const footer = document.createElement('div');
            footer.className = 'sst-fp-footer';

            const leftBtn = document.createElement('button');
            leftBtn.type = 'button';
            leftBtn.className = 'sst-fp-btn-clear';

            if (inputType === 'time') {
                leftBtn.textContent = isRequired ? 'Ahora' : 'Limpiar';
                leftBtn.addEventListener('click', function () {
                    if (isRequired) {
                        const now = new Date();
                        const minD = fp.config.minDate;
                        const maxD = fp.config.maxDate;
                        if (maxD && now > maxD) {
                            fp.setDate(maxD, true);
                        } else if (minD && now < minD) {
                            fp.setDate(minD, true);
                        } else {
                            fp.setDate(now, true);
                        }
                    } else {
                        fp.clear();
                    }
                    fp.close();
                });
            } else {
                leftBtn.textContent = isRequired ? 'Hoy' : 'Limpiar';
                leftBtn.addEventListener('click', function () {
                    if (isRequired) {
                        const now = new Date();
                        const minD = fp.config.minDate;
                        const maxD = fp.config.maxDate;
                        if (maxD && now > maxD) {
                            fp.setDate(maxD, true);
                        } else if (minD && now < minD) {
                            fp.setDate(minD, true);
                        } else {
                            fp.setDate(now, true);
                        }
                    } else {
                        fp.clear();
                    }
                });
            }

            const doneBtn = document.createElement('button');
            doneBtn.type = 'button';
            doneBtn.className = 'sst-fp-btn-done';
            doneBtn.textContent = 'Listo';
            doneBtn.addEventListener('click', function () {
                if (!origEl.value && (inputType === 'datetime-local' || inputType === 'time')) {
                    fp.setDate(new Date(), true);
                }
                fp.close();
            });

            footer.appendChild(leftBtn);
            footer.appendChild(doneBtn);
            fp.calendarContainer.appendChild(footer);
        }

        window.setupSSTDateTimePickers = function (container) {
            if (typeof flatpickr === 'undefined') return;
            const root = container || document;
            const inputs = root.querySelectorAll
                ? root.querySelectorAll('input[type="date"], input[type="datetime-local"], input[type="time"]')
                : [];

            const esLocale = (flatpickr.l10ns && flatpickr.l10ns.es) ? flatpickr.l10ns.es : 'default';

            inputs.forEach(function (el) {
                if (el.dataset.fpInit === 'true' || el.classList.contains('flatpickr-input')) return;
                el.dataset.fpInit = 'true';

                const inputType = (el.getAttribute('type') || 'date').toLowerCase();
                el.dataset.fpType = inputType;
                const isTimeOnly = inputType === 'time';
                const isDateTime = inputType === 'datetime-local';
                const isRequired = el.hasAttribute('required');
                const isHiddenHeaderPicker = (el.id === 'datePickerHeader') || el.classList.contains('w-0');

                if (isRequired) {
                    el.dataset.sstRequired = 'true';
                    el.removeAttribute('required');
                }

                const cleanClass = (el.className || '')
                    .replace(/\bcursor-pointer\b/g, '')
                    .trim();

                const iconClass = isTimeOnly
                    ? 'sst-fp-time-input'
                    : (isDateTime ? 'sst-fp-datetime-input' : 'sst-fp-date-input');

                const placeholder = el.getAttribute('placeholder') ||
                    (isTimeOnly ? '--:--' : (isDateTime ? 'dd / mm / aaaa , --:-- --' : 'dd / mm / aaaa'));

                const initialVal = nativeValueDesc ? nativeValueDesc.get.call(el) : el.value;
                const minAttr = el.getAttribute('min');
                const maxAttr = el.getAttribute('max');

                const opts = {
                    locale: esLocale,
                    disableMobile: true,
                    allowInput: false,
                    clickOpens: !isHiddenHeaderPicker,
                    enableTime: isTimeOnly || isDateTime,
                    noCalendar: isTimeOnly,
                    time_24hr: isTimeOnly,
                    dateFormat: isTimeOnly ? 'H:i' : (isDateTime ? 'Y-m-d\\TH:i' : 'Y-m-d'),
                    altInput: !isHiddenHeaderPicker,
                    altFormat: isTimeOnly ? 'H:i' : (isDateTime ? 'd/m/Y, h:i K' : 'd/m/Y'),
                    altInputClass: cleanClass + ' ' + iconClass + ' cursor-pointer bg-white',
                    defaultDate: initialVal ? parseLocalDateTime(initialVal, isTimeOnly) : undefined,
                    minDate: minAttr ? parseLocalDateTime(minAttr, isTimeOnly) : undefined,
                    maxDate: maxAttr ? parseLocalDateTime(maxAttr, isTimeOnly) : undefined,
                    onReady: function (selectedDates, dateStr, instance) {
                        if (instance.altInput) {
                            instance.altInput.placeholder = placeholder;
                            if (el.getAttribute('aria-label')) {
                                instance.altInput.setAttribute('aria-label', el.getAttribute('aria-label'));
                            }
                            if (el.getAttribute('title')) {
                                instance.altInput.setAttribute('title', el.getAttribute('title'));
                            }
                        }
                        if (isTimeOnly || isDateTime) {
                            buildFooterBar(instance, inputType, isRequired, el);
                        }
                    },
                    onOpen: function (selectedDates, dateStr, instance) {
                        requestAnimationFrame(function () {
                            const cal = instance.calendarContainer;
                            if (!cal) return;
                            const rect = cal.getBoundingClientRect();
                            if (rect.top < 12) {
                                const curTop = parseFloat(cal.style.top) || 0;
                                cal.style.top = (curTop + (12 - rect.top)) + 'px';
                            } else if (rect.bottom > window.innerHeight - 12) {
                                const curTop = parseFloat(cal.style.top) || 0;
                                const shift = rect.bottom - (window.innerHeight - 12);
                                cal.style.top = Math.max(12 + window.scrollY, curTop - shift) + 'px';
                            }
                        });
                    },
                    onChange: function () {
                        if (fp && fp.altInput) {
                            fp.altInput.classList.remove('border-rose-500', 'ring-2', 'ring-rose-200');
                        }
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                };

                if (isHiddenHeaderPicker && el.parentElement) {
                    const anchorBtn = el.parentElement.querySelector('button');
                    if (anchorBtn) {
                        opts.positionElement = anchorBtn;
                    }
                }

                const fp = flatpickr(el, opts);

                // Ocultar ícono de calendario gris duplicado a la izquierda y conservar solo el verde a la derecha
                if (!isTimeOnly && !isHiddenHeaderPicker && el.parentElement) {
                    const leftIcons = el.parentElement.querySelectorAll('i[class*="fa-calendar"]');
                    let hidDuplicate = false;
                    leftIcons.forEach(function (icon) {
                        if (icon.closest('button')) return;
                        const iconWrap = icon.parentElement;
                        if (iconWrap && iconWrap !== el.parentElement && iconWrap.children.length === 1 && !iconWrap.querySelector('input')) {
                            iconWrap.style.display = 'none';
                        } else {
                            icon.style.display = 'none';
                        }
                        hidDuplicate = true;
                    });
                    if (hidDuplicate && fp.altInput) {
                        fp.altInput.style.setProperty('padding-left', '0.85rem', 'important');
                    }
                }

                el.showPicker = function () {
                    fp.open();
                };

                const origSetAttr = el.setAttribute.bind(el);
                const origRemoveAttr = el.removeAttribute.bind(el);
                el.setAttribute = function (name, value) {
                    origSetAttr(name, value);
                    if (name === 'min') fp.set('minDate', parseLocalDateTime(String(value), isTimeOnly));
                    if (name === 'max') fp.set('maxDate', parseLocalDateTime(String(value), isTimeOnly));
                };
                el.removeAttribute = function (name) {
                    origRemoveAttr(name);
                    if (name === 'min') fp.set('minDate', null);
                    if (name === 'max') fp.set('maxDate', null);
                };

                if (nativeValueDesc) {
                    Object.defineProperty(el, 'value', {
                        configurable: true,
                        get: function () {
                            return nativeValueDesc.get.call(el);
                        },
                        set: function (val) {
                            if (el._sstSettingFpValue) {
                                nativeValueDesc.set.call(el, val);
                                return;
                            }
                            el._sstSettingFpValue = true;
                            try {
                                const strVal = val == null ? '' : String(val);
                                nativeValueDesc.set.call(el, strVal);
                                if (strVal.trim() === '') {
                                    fp.clear(false);
                                } else {
                                    fp.setDate(parseLocalDateTime(strVal, isTimeOnly), false);
                                }
                            } finally {
                                el._sstSettingFpValue = false;
                            }
                        }
                    });
                }

                const ownerForm = el.closest('form');
                if (ownerForm && ownerForm.dataset.fpResetBound !== 'true') {
                    ownerForm.dataset.fpResetBound = 'true';
                    ownerForm.addEventListener('reset', function () {
                        setTimeout(function () {
                            ownerForm.querySelectorAll('input[data-fp-init="true"]').forEach(function (inp) {
                                if (inp._flatpickr) {
                                    const cur = nativeValueDesc ? nativeValueDesc.get.call(inp) : inp.value;
                                    if (!cur) inp._flatpickr.clear(false);
                                    else inp._flatpickr.setDate(parseLocalDateTime(cur, inp.dataset.fpType === 'time'), false);
                                }
                            });
                        }, 0);
                    });
                }
            });
        };

        // Cerrar calendario flotante al hacer scroll en modales o página para evitar que quede despegado
        document.addEventListener('scroll', function (e) {
            if (e.target && e.target.closest && e.target.closest('.flatpickr-calendar')) return;
            document.querySelectorAll('input[data-fp-init="true"]').forEach(function (inp) {
                if (inp._flatpickr && inp._flatpickr.isOpen) {
                    inp._flatpickr.close();
                }
            });
        }, true);

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !(form instanceof HTMLFormElement)) return;
            const reqPickers = form.querySelectorAll('input[data-sst-required="true"]');
            for (const el of reqPickers) {
                if (!el.value || !el.value.trim()) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    if (el._flatpickr) {
                        if (el._flatpickr.altInput) {
                            el._flatpickr.altInput.classList.add('border-rose-500', 'ring-2', 'ring-rose-200');
                            el._flatpickr.altInput.focus();
                        }
                        el._flatpickr.open();
                    }
                    return;
                }
            }
        }, true);

        // Reposicionar o cerrar popups Flatpickr al hacer scroll dentro de modales o la página
        document.addEventListener('scroll', function (e) {
            const target = e.target;
            if (target && target.closest && target.closest('.flatpickr-calendar')) return;

            document.querySelectorAll('input[data-fp-init="true"]').forEach(function (inp) {
                const inst = inp._flatpickr;
                if (!inst || !inst.isOpen) return;

                const anchor = inst.altInput || inst._positionElement || inp;
                if (!anchor || !document.body.contains(anchor)) {
                    inst.close();
                    return;
                }

                const rect = anchor.getBoundingClientRect();
                if (rect.bottom < 0 || rect.top > window.innerHeight) {
                    inst.close();
                    return;
                }

                if (typeof inst._positionCalendar === 'function') {
                    inst._positionCalendar();
                }
            });
        }, true);

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function () {
                window.setupSSTDateTimePickers(document);
            });
        } else {
            window.setupSSTDateTimePickers(document);
        }
    })();
</script>
