@extends('../layout/' . $layout)

@section('subhead')
    <title>Edit Company</title>
@endsection

@push('css')
    <style>
        /* Transliteration Suggestion Menu */
        .translit-suggestions-menu {
            position: absolute;
            z-index: 9999;
            background: #ffffff;
            border: 1px solid #dcdfe6;
            border-radius: 6px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
            list-style: none;
            margin: 4px 0 0 0;
            padding: 4px 0;
            min-width: 180px;
            font-size: 14px;
            display: none;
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
    </style>
@endpush

@section('subcontent')
    <div class="intro-y box px-5 pt-5 mt-5 pb-5">
        <form method="POST" enctype="multipart/form-data" action="{{ route('sbuEditSave') }}">
            @csrf
        <div class="row text-center">
            <center>
                <input type="file" id="upload" accept=".png,.jpg,.jpeg,.gif,.tif" class="form-control" name="buLogo" onchange="readURL(this); iSize();" hidden />
                <a href="" onclick="document.getElementById('upload').click(); return false">

                    <div class="w-40 h-40  flex-none image-fit position-relative ">
                        @if ($company_sbu_levels->sbu_logo_path)
                            <img alt="Rubick"id="blah" class="rounded-circle border border-info p-1" src="{{ asset($company_sbu_levels->sbu_logo_path) }}">
                        @else
                            <img alt="Rubick"id="blah" class="rounded-circle border border-info p-1" src="{{ asset('resources/images/appimages/logoplus.png') }}">
                        @endif
                    </div>

                </a>
                <h2 class="fw-medium fs-base me-auto mt-1" id="imageSize"> 0 KB</h2>
            </center>
        </div>

        <div class="border border-1">

            <div class="row p-2">

                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="sbu_name">Company Name</label>
                        <input id="sbu_name" name="sbu_name" type="text" value="{{ old('sbu_name') ?? $company_sbu_levels->sbu_name}}"  class="form-control"
                            placeholder="Enter Company Name">
                            <input type="text" id="sbuID" name="sbuID" value="{{ old('id') ?? $company_sbu_levels->id}}" hidden>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="sbu_name_bn">কোম্পানির নাম</label>
                        <input id="sbu_name_bn" name="sbu_name_bn" type="text" 
                            value="{{ old('sbu_name_bn') ?? $company_sbu_levels->sbu_name_bn }}" 
                            class="form-control" placeholder="কোম্পানির নাম লিখুন" autocomplete="off">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="sbu_owner_name">Owner Name</label>
                        <input id="sbu_owner_name" name="sbu_owner_name" type="text" 
                            value="{{ old('sbu_owner_name') ?? $company_sbu_levels->sbu_owner_name }}"  
                            class="form-control" placeholder="Enter Owner Name">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="sbu_owner_name_bn">মালিকের নাম (বাংলা)</label>
                        <input id="sbu_owner_name_bn" name="sbu_owner_name_bn" type="text" 
                            value="{{ old('sbu_owner_name_bn') ?? $company_sbu_levels->sbu_owner_name_bn }}" 
                            class="form-control" placeholder="মালিকের নাম বাংলায় লিখুন" autocomplete="off">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_code">Short Code</label>
                        <input id="sbu_code" name="sbu_code" type="text" value="{{ old('sbu_code') ?? $company_sbu_levels->sbu_code }}" class="form-control" placeholder="Company Short Code">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="sbu_business_type">Type of Business</label>
                        <input id="sbu_business_type" name="sbu_business_type" type="text" value="{{ old('sbu_business_type') ?? $company_sbu_levels->sbu_business_type}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Type of Business">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_establishment">Establishment Date</label>
                        <input id="sbu_establishment" name="sbu_establishment" type="date" placeholder="dd-mm-yyyy" value="{{ old('sbu_establishment') ?? $company_sbu_levels->sbu_establishment}}" class="form-control">
                    </div>

                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_phone">Phone</label>
                        <input id="sbu_phone" name="sbu_phone" type="text" placeholder="Company Phone" value="{{ old('sbu_phone') ?? $company_sbu_levels->sbu_phone}}" class="form-control">
                    </div>

                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_email">Email</label>
                        <input id="sbu_email" name="sbu_email" type="email" placeholder="Company Email" value="{{ old('sbu_email') ?? $company_sbu_levels->sbu_email}}" class="form-control">
                    </div>

                </div>
                <div class="col-lg-3 col-md-6">

                    <div class="mt-3 fw-medium">
                        <label for="sbu_email">Do You Have Multiple Brand Opration ?</label>
                        <select class="form-select" name="sbu_multi_org" id="sbu_multi_org">
                            <option value="1" {{ $company_sbu_levels->sbu_multi_org=="1" ? "selected" : "" }}>Yes</option>
                            <option value="0" {{ $company_sbu_levels->sbu_multi_org=="0" ? "selected" : "" }} >No</option>
                        </select>
                    </div>

                </div>

            </div>

        </div>

        <div class="border border-1">

            <div class="row bg-primary m-2 h-10 align-items-center rounded">
                <p class="text-white" >Primary Contact Information</p>
            </div>

            <div class="row p-2">

                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_contact_name">Contact Name</label>
                        <input id="sbu_contact_name" name="sbu_contact_name" type="text" value="{{ old('sbu_contact_name') ?? $company_sbu_levels->sbu_contact_name}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Name">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_contact_designation">Contct Designation</label>
                        <input id="sbu_contact_designation" name="sbu_contact_designation" type="text" value="{{ old('sbu_contact_designation') ?? $company_sbu_levels->sbu_contact_designation}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Designation">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_contact_mobile">Contact Mobile</label>
                        <input id="sbu_contact_mobile" name="bu_contact_mobile" type="text" value="{{ old('sbu_contact_mobile') ?? $company_sbu_levels->sbu_contact_mobile}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Mobile">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="mt-3 fw-medium">
                        <label for="bu_contact_email">Contact Email</label>
                        <input id="sbu_contact_email" name="sbu_contact_email" type="text" value="{{ old('sbu_contact_email') ?? $company_sbu_levels->sbu_contact_email}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Contact Email">
                    </div>
                </div>

            </div>
        </div>

        <div class="border border-1">

            <div class="row bg-primary m-2 h-10 align-items-center rounded">
                <p class="text-white" >Address</p>
            </div>

            <div class="row p-2">

                <div class="col-lg-12">
                    <div class="mt-3 fw-medium">
                        <label for="bu_full_address">Address</label>
                        <input id="sbu_full_address" name="sbu_full_address" type="text" value="{{ old('sbu_full_address') ?? $company_sbu_levels->sbu_full_address}}"
                            onkeyup="this.value = initCap(this.value);" class="form-control"
                            placeholder="Company Full Address">
                    </div>
                </div>

            </div>
        </div>

        <div class="d-flex mt-5">
            <button type="reset" id="proSubmit" class="btn-hover-sm color-4 hvr-grow m-3"><i data-feather="x-octagon" class="w-5 h-5"></i> Clear</button>
            <button type="submit" id="proSubmit" class="btn-hover-sm color-3 hvr-grow m-3 ms-auto"><i data-feather="save" class="w-5 h-5"></i> Save</button>
        </div>
        </form>
    </div>

@endsection

@section('script')
    <script src="{{ asset('/resources/js/avro-v1.1.4.min.js') }}"></script>
    <script type="text/javascript">

        function readURL(input) {

            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    $('#blah').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function iSize() {
            var input = document.getElementById('upload');
            var file = input.files;
            var fileSize = Math.round((file[0].size / 1024));
            if (fileSize < 2048) {
                $("#imageSize").html('Size : ' + fileSize + ' KB' + '( Approved Size)');
                $("#imageSize").css("color", "green");
                $('#proSubmit').prop('disabled', false);
            } else {
                $("#imageSize").html('Size : ' + fileSize + ' KB' + ' (Image Image Size must be within 2048 KB)');
                $("#imageSize").css("color", "red");
                // $('#blah').attr('src',"{{URL::asset('resources/images/appimages/logoplus.png')}}" );
            }

        }

        @if (!empty($errors->all()))
            @foreach ($errors->all() as $eerror)
                message("{{ $eerror }}", '#FF0000', 'white', 'error', 'error');
            @endforeach
        @endif

        @if (Session::has('messege'))
            var type = "{{ Session::get('alert-type') }}"
            var mess = "{{ Session::get('messege') }}"
            switch (type) {
                case 's':
                    message(mess, '#29912b', 'white', 'error', 'Success');
                    break;
                case 'e':
                    message(mess, '#FF0000', 'white', 'error', 'error');
                    break;
            }
        @endif

        // 1. Offline Avro Phonetic parser (Fallback & instant zero-lag typing)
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

        // 2. Google Input Tools Transliteration with Avro Fallback
        async function transliterateText(text) {
            if (!text || !text.trim()) return '';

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

                if (!response.ok) throw new Error('HTTP ' + response.status);

                var data = await response.json();
                if (data && data[0] === 'SUCCESS' && Array.isArray(data[1])) {
                    return data[1].map(function (item) {
                        return (item[1] && item[1][0]) ? item[1][0] : item[0];
                    }).join(' ');
                } else {
                    throw new Error('Invalid response');
                }
            } catch (err) {
                console.warn('Google Input Tools fallback to Avro:', err.message || err);
                return avroTransliterate(text);
            }
        }

        // 3. Auto-transliteration from English to Bangla (Instant Avro + Debounced Google Refinement)
        function bindAutoTransliteration(sourceSelector, targetSelector) {
            var latestRequestId = 0;
            var debounceTimer;

            $(sourceSelector).on('input', function () {
                var englishVal = $(this).val();
                if (!englishVal) {
                    $(targetSelector).val('');
                    return;
                }

                // Instant offline feedback via Avro
                var instantVal = avroTransliterate(englishVal);
                $(targetSelector).val(instantVal);

                // Debounced refinement via Google Input Tools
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

        // 4. Fetch up to 5 alternative suggestions from Google Input Tools
        async function getTransliterationSuggestions(word, maxResults = 5) {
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
            } catch (e) {
                console.warn("Google suggestions fallback to Avro:", e.message || e);
            }

            var fallback = avroTransliterate(word);
            return fallback ? [fallback] : [];
        }

        // 5. Floating Suggestion Dropdown UI Controller
        var TranslitDropdown = (function () {
            var $menu = null;
            var currentInput = null;
            var activeIndex = 0;
            var currentSuggestions = [];
            var wordBoundary = { start: 0, end: 0, word: '' };

            function init() {
                if ($('#translitMenu').length === 0) {
                    $menu = $('<ul id="translitMenu" class="translit-suggestions-menu"></ul>').appendTo('body');

                    // Click to select
                    $menu.on('mousedown', 'li', function (e) {
                        e.preventDefault();
                        var idx = $(this).data('index');
                        selectSuggestion(idx);
                    });

                    // Dismiss on clicking outside or scrolling
                    $(document).on('mousedown', function (e) {
                        if (!$(e.target).closest('#translitMenu').length && !$(e.target).is(currentInput)) {
                            hide();
                        }
                    });

                    $(window).on('scroll resize', function () {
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
                }).show();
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

                // Dispatches change on the Bangla input only (English input is NOT affected)
                $(currentInput).trigger('change');
                hide();
            }

            function handleKeyDown(e, input) {
                if (!$menu || !$menu.is(':visible')) return;

                var key = e.key;

                // Numbers 1-5 selection
                if (key >= '1' && key <= '5') {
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
                    $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
                } else if (key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = (activeIndex - 1 + currentSuggestions.length) % currentSuggestions.length;
                    $menu.find('li').removeClass('active').eq(activeIndex).addClass('active');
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

        // 6. Attach suggestion dropdown to Bengali input fields
        function attachBanglaInputSuggestions(selector) {
            TranslitDropdown.init();

            var debounceTimer;

            $(selector).on('keydown', function (e) {
                TranslitDropdown.handleKeyDown(e, this);
            });

            $(selector).on('input', function (e) {
                var input = this;
                var boundary = TranslitDropdown.getCurrentWord(input);

                if (!boundary || !boundary.word) {
                    TranslitDropdown.hide();
                    return;
                }

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(async function () {
                    var suggestions = await getTransliterationSuggestions(boundary.word, 5);
                    if ($(input).is(':focus')) {
                        TranslitDropdown.show(input, suggestions, boundary);
                    }
                }, 200);
            });

            $(selector).on('blur', function () {
                setTimeout(function () {
                    TranslitDropdown.hide();
                }, 200);
            });
        }

        $(document).ready(function () {
            // Auto-transliterate English Company Name to Bangla Field
            bindAutoTransliteration('#sbu_name', '#sbu_name_bn');

            // Auto-transliterate English Owner Name to Bangla Field
            bindAutoTransliteration('#sbu_owner_name', '#sbu_owner_name_bn');

            // Attach 5-suggestion interactive dropdown when typing directly in Bangla fields
            attachBanglaInputSuggestions('#sbu_name_bn, #sbu_owner_name_bn');
        });
    </script>
@endsection
