/**
 * Bangla Transliteration & Phonetic Suggestion Engine
 * Provides instant Avro phonetic conversion, debounced Google Input Tools refinement,
 * and floating transliteration suggestion menus with full keyboard navigation & auto-scrolling.
 */
(function (window, $) {
    'use strict';

    // 1. Auto-inject CSS for suggestion dropdown if not already in document
    (function injectStyles() {
        if (!document.getElementById('translit-suggestions-style')) {
            var style = document.createElement('style');
            style.id = 'translit-suggestions-style';
            style.innerHTML = `
                .translit-suggestions-menu {
                    position: absolute;
                    z-index: 1065 !important;
                    background: #ffffff;
                    border: 1px solid #dcdfe6;
                    border-radius: 6px;
                    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
                    list-style: none;
                    margin: 4px 0 0 0;
                    padding: 4px 0;
                    min-width: 180px;
                    max-height: 180px;
                    overflow-y: auto;
                    overflow-x: hidden;
                    scrollbar-width: thin;
                    font-size: 14px;
                    display: none;
                }
                .translit-suggestions-menu::-webkit-scrollbar {
                    width: 6px;
                }
                .translit-suggestions-menu::-webkit-scrollbar-thumb {
                    background-color: #cbd5e1;
                    border-radius: 3px;
                }
                .translit-suggestions-menu li {
                    padding: 7px 12px;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    transition: background-color 0.15s ease;
                    color: #2d3748;
                }
                .translit-suggestions-menu li.active,
                .translit-suggestions-menu li:hover {
                    background-color: #f0f4ff;
                    color: #34328f;
                    font-weight: 500;
                }
                .translit-suggestions-menu li .num-key {
                    font-size: 11px;
                    color: #718096;
                    background: #edf2f7;
                    border-radius: 3px;
                    padding: 1px 5px;
                    margin-right: 8px;
                    font-weight: 600;
                }
            `;
            document.head.appendChild(style);
        }
    })();

    // 2. Offline Avro Phonetic parser (instant zero-lag typing)
    function avroTransliterate(text) {
        if (!text) return '';
        try {
            if (typeof OmicronLab !== 'undefined' && OmicronLab.Avro && OmicronLab.Avro.Phonetic) {
                return OmicronLab.Avro.Phonetic.parse(text);
            }
        } catch (e) {
            console.error("Avro parsing error:", e);
        }
        return text;
    }

    // 3. Google Input Tools Transliteration with Avro Fallback
    async function transliterateText(text) {
        if (!text || !text.trim()) return '';

        // If offline, fallback immediately to Avro
        if (typeof navigator !== 'undefined' && !navigator.onLine) {
            return avroTransliterate(text);
        }

        var itc = 'bn-t-i0-und';
        var url = 'https://inputtools.google.com/request?text=' + encodeURIComponent(text) +
            '&itc=' + itc + '&num=1&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage';

        var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
        var timeoutId = controller ? setTimeout(function () { controller.abort(); }, 2500) : null;

        try {
            var response = await fetch(url, controller ? { signal: controller.signal } : {});
            if (timeoutId) clearTimeout(timeoutId);

            if (!response.ok) {
                throw new Error('Google Input Tools HTTP ' + response.status);
            }

            var data = await response.json();
            if (data && data[0] === 'SUCCESS' && Array.isArray(data[1])) {
                return data[1].map(function (item) {
                    return (item[1] && item[1][0]) ? item[1][0] : item[0];
                }).join(' ');
            } else {
                throw new Error('Invalid Google Input Tools response');
            }
        } catch (err) {
            return avroTransliterate(text);
        }
    }

    // 4. Auto-transliteration from English to Bangla (Instant Avro + Debounced Google Refinement)
    function bindAutoTransliteration(sourceSelector, targetSelector) {
        var latestRequestId = 0;
        var debounceTimer;

        $(sourceSelector).on('input', function () {
            var englishVal = $(this).val();
            if (!englishVal) {
                $(targetSelector).val('');
                return;
            }

            // 1. Instant offline transliteration via Avro for smooth typing feedback
            var instantVal = avroTransliterate(englishVal);
            $(targetSelector).val(instantVal);

            // 2. Debounced refinement via Google Input Tools with fallback
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(async function () {
                var currentReq = ++latestRequestId;
                var refinedVal = await transliterateText(englishVal);
                if (currentReq === latestRequestId && refinedVal) {
                    $(targetSelector).val(refinedVal);
                    $(targetSelector).trigger('change');
                }
            }, 350);
        });
    }

    // 5. Pure Avro transliteration binding (ideal for numeric fields e.g., NID, measurements)
    // function bindAvroAutoTransliteration(sourceSelector, targetSelector) {
    //     $(sourceSelector).on('input', function () {
    //         var englishVal = $(this).val();
    //         var banglaVal = avroTransliterate(englishVal);
    //         $(targetSelector).val(banglaVal);
    //         $(targetSelector).trigger('change');
    //     });
    // }

    function bindAvroAutoTransliteration(sourceSelector, targetSelector) {
        $(sourceSelector).on('input', function () {
            var englishVal = $(this).val();
            // Replace Bengali Daari (।) with decimal dot (.) for numeric fields
            var banglaVal = avroTransliterate(englishVal).replace(/।/g, '.');
            $(targetSelector).val(banglaVal);
            $(targetSelector).trigger('change');
        });
    }

    // 6. Date transliteration helper
    function syncDateToBangla(dateVal) {
        if (!dateVal) return '';
        if (typeof moment !== 'undefined') {
            var m = moment(dateVal, ['DD-MMM-YYYY', 'DD-MMM-Y', 'DD-MM-YYYY', 'YYYY-MM-DD']);
            if (m.isValid()) {
                return avroTransliterate(m.format('DD-MM-YYYY'));
            }
        }
        return avroTransliterate(dateVal);
    }

    // 7. Fetch suggestions from Google Input Tools with Avro fallback
    async function getTransliterationSuggestions(word, maxResults) {
        maxResults = maxResults || 10;
        if (!word || !word.trim()) return [];

        if (typeof navigator !== 'undefined' && !navigator.onLine) {
            var avroResult = avroTransliterate(word);
            return avroResult ? [avroResult] : [];
        }

        var itc = 'bn-t-i0-und';
        var url = 'https://inputtools.google.com/request?text=' + encodeURIComponent(word) +
            '&itc=' + itc + '&num=' + maxResults + '&cp=0&cs=1&ie=utf-8&oe=utf-8&app=demopage';

        try {
            var controller = typeof AbortController !== 'undefined' ? new AbortController() : null;
            var timer = controller ? setTimeout(function () { controller.abort(); }, 2000) : null;

            var res = await fetch(url, controller ? { signal: controller.signal } : {});
            if (timer) clearTimeout(timer);

            if (!res.ok) throw new Error("HTTP error " + res.status);
            var data = await res.json();

            if (data && data[0] === 'SUCCESS' && data[1] && data[1][0] && Array.isArray(data[1][0][1])) {
                return data[1][0][1];
            }
        } catch (e) { }

        var fallback = avroTransliterate(word);
        return fallback ? [fallback] : [];
    }

    // 8. Floating Suggestion Dropdown UI Controller
    var TranslitDropdown = (function () {
        var $menu = null;
        var currentInput = null;
        var activeIndex = 0;
        var currentSuggestions = [];
        var wordBoundary = { start: 0, end: 0, word: '' };

        function init() {
            if ($('#translitMenu').length === 0) {
                $menu = $('<ul id="translitMenu" class="translit-suggestions-menu"></ul>').appendTo('body');

                // Click selection
                $menu.on('mousedown', 'li', function (e) {
                    e.preventDefault();
                    var idx = $(this).data('index');
                    selectSuggestion(idx);
                });

                // Dismiss on clicking outside
                $(document).on('mousedown', function (e) {
                    if (!$(e.target).closest('#translitMenu').length && !$(e.target).is(currentInput)) {
                        hide();
                    }
                });

                $(window).add('.modal, .modal-body').on('scroll resize', function () {
                    hide();
                });
            } else {
                $menu = $('#translitMenu');
            }
        }

        function getCurrentWord(input) {
            var pos = input.selectionStart || 0;
            var text = input.value || '';
            var left = text.slice(0, pos);
            var match = left.match(/[a-zA-Z0-9]+$/);
            if (!match) return null;

            return {
                word: match[0],
                start: pos - match[0].length,
                end: pos
            };
        }

        function show(input, suggestions, boundary) {
            if (!suggestions || suggestions.length === 0) {
                hide();
                return;
            }

            currentInput = input;
            currentSuggestions = suggestions;
            wordBoundary = boundary;
            activeIndex = 0;

            var html = '';
            suggestions.forEach(function (sug, idx) {
                var num = idx + 1;
                html += '<li data-index="' + idx + '" class="' + (idx === 0 ? 'active' : '') + '">' +
                    '<span><span class="num-key">' + num + '</span>' + $('<div>').text(sug).html() + '</span>' +
                    '</li>';
            });
            $menu.html(html);

            var offset = $(input).offset();
            $menu.css({
                top: offset.top + $(input).outerHeight() + 3,
                left: offset.left,
                minWidth: Math.max($(input).outerWidth(), 200)
            }).scrollTop(0).show();
        }

        function hide() {
            if ($menu) $menu.hide();
            currentInput = null;
            currentSuggestions = [];
        }

        function selectSuggestion(index) {
            if (!currentInput || !currentSuggestions[index]) return;
            var chosen = currentSuggestions[index];

            var val = currentInput.value;
            var before = val.substring(0, wordBoundary.start);
            var after = val.substring(wordBoundary.end);
            currentInput.value = before + chosen + after;

            var newPos = wordBoundary.start + chosen.length;
            currentInput.setSelectionRange(newPos, newPos);

            $(currentInput).trigger('change');
            if (typeof window.syncBanglaReferences === 'function') {
                window.syncBanglaReferences();
            }
            hide();
        }

        function handleKeyDown(e, input) {
            if (!$menu || !$menu.is(':visible')) return;

            var key = e.key;

            if (key >= '1' && key <= '9') {
                var idx = parseInt(key, 10) - 1;
                if (idx < currentSuggestions.length) {
                    e.preventDefault();
                    selectSuggestion(idx);
                    return;
                }
            }

            if (key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % currentSuggestions.length;
                var $active = $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                if ($active.length && $active[0].scrollIntoView) {
                    $active[0].scrollIntoView({ block: 'nearest' });
                }
            } else if (key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + currentSuggestions.length) % currentSuggestions.length;
                var $active = $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                if ($active.length && $active[0].scrollIntoView) {
                    $active[0].scrollIntoView({ block: 'nearest' });
                }
            } else if (key === 'Enter' || key === 'Tab') {
                e.preventDefault();
                selectSuggestion(activeIndex);
            } else if (key === 'Escape') {
                hide();
            }
        }

        return {
            init: init,
            show: show,
            hide: hide,
            getCurrentWord: getCurrentWord,
            handleKeyDown: handleKeyDown
        };
    })();

    // 9. Attach suggestion dropdown to Bengali input fields
    function attachBanglaInputSuggestions(selector, maxResults) {
        maxResults = maxResults || 10;
        TranslitDropdown.init();

        var debounceTimer;

        $(selector).on('keydown', function (e) {
            TranslitDropdown.handleKeyDown(e, this);
        });

        $(selector).on('input', function () {
            var input = this;
            var boundary = TranslitDropdown.getCurrentWord(input);

            if (!boundary || !boundary.word) {
                TranslitDropdown.hide();
                return;
            }

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(async function () {
                var suggestions = await getTransliterationSuggestions(boundary.word, maxResults);
                if ($(input).is(':focus')) {
                    TranslitDropdown.show(input, suggestions, boundary);
                }
            }, 180);
        });

        $(selector).on('blur', function () {
            setTimeout(function () {
                TranslitDropdown.hide();
            }, 200);
        });
    }

    // 10. Declarative Auto-binding for data attributes on document ready
    $(function () {
        $('[data-translit-to]').each(function () {
            var target = $(this).data('translit-to');
            bindAutoTransliteration(this, target);
        });

        $('[data-translit-avro-to]').each(function () {
            var target = $(this).data('translit-avro-to');
            bindAvroAutoTransliteration(this, target);
        });

        $('[data-translit-suggest]').each(function () {
            attachBanglaInputSuggestions(this);
        });
    });

    // 11. Global Export
    window.avroTransliterate = avroTransliterate;
    window.transliterateText = transliterateText;
    window.syncDateToBangla = syncDateToBangla;
    window.bindAutoTransliteration = bindAutoTransliteration;
    window.bindAvroAutoTransliteration = bindAvroAutoTransliteration;
    window.getTransliterationSuggestions = getTransliterationSuggestions;
    window.TranslitDropdown = TranslitDropdown;
    window.attachBanglaInputSuggestions = attachBanglaInputSuggestions;

})(window, jQuery);
