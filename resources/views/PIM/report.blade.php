<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>সার্ভিস বহি (Service Book) – ফরম নং-৭</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap">
    <style>
        body {
            margin: 0;
            background: #e7e5dc;
        }

        .pg {
            width: 794px;
            height: 296.5mm;
            box-sizing: border-box;
            background: #fff;
            padding: 18px;
            font-family: "Noto Sans Bengali", sans-serif;
            color: #1c1917;
            font-size: 11px;
            line-height: 1.45;
            margin: 20px auto;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
        }

        .fr {
            border: 2px solid #064e3b;
            height: 100%;
            box-sizing: border-box;
            padding: 24px 34px 0;
            position: relative;
        }

        .sec {
            background: #064e3b;
            color: #fde68a;
            text-align: center;
            font-weight: 700;
            font-size: 11px;
            padding: 7px;
            border-radius: 3px;
            margin: 18px 0 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #d9d7cf;
            padding: 7px 9px;
            vertical-align: middle;
        }

        th {
            background: #f5f4ef;
            font-weight: 600;
            text-align: center;
        }

        .l {
            background: #f7f6f2;
            color: #44403c;
            width: 17%;
        }

        .c {
            text-align: center;
        }

        .r {
            text-align: right;
            white-space: nowrap;
        }

        .ft {
            position: absolute;
            left: 34px;
            right: 34px;
            bottom: 12px;
            border-top: 1px solid #d9d7cf;
            padding-top: 7px;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #44403c;
        }

        .box {
            flex: 1;
            border: 1px solid #d9d7cf;
            border-radius: 5px;
            background: #f7f6f2;
            padding: 8px;
            text-align: center;
            font-weight: 600;
            font-size: 10px;
        }

        .ph {
            border: 1px solid #d9d7cf;
            background: #fff;
            color: #a8a29e;
            font-weight: 400;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
        }

        @page {
            size: A4;
            margin: 0;
        }

        /* @media print {
            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .pg {
                margin: 0;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
            }

            .pg:last-child {
                page-break-after: auto;
                break-after: auto;
            }
        } */

        @media print {
            html, body {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .pg {
                width: 210mm !important;
                height: 296.5mm !important; 
                margin: 0 !important;
                box-shadow: none !important;
                page-break-after: always !important;
                break-after: page !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                overflow: hidden !important; 
            }
            /* :last-child এর বদলে :last-of-type ব্যবহার করুন */
            .pg:last-of-type {
                page-break-after: avoid !important;
                break-after: avoid !important;
            }
        }

        @media (max-width: 820px) {
            body {
                overflow-x: auto;
            }

            .pg {
                margin: 12px 0;
            }
        }
    </style>
</head>
<body>

@php
    $en2bn = function ($number) {
        if ($number === null || $number === '') {
            return '-';
        }
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return str_replace($en, $bn, (string) $number);
    };

    $formatDateBn = function ($date) use ($en2bn) {
        if (!$date) {
            return '-';
        }
        try {
            $formatted = \Carbon\Carbon::parse($date)->format('d-m-Y');
            return $en2bn($formatted);
        } catch (\Exception $e) {
            return $en2bn($date);
        }
    };

    // Date of Birth & Age
    $dobText = '-';
    if (!empty($employee->dob_bn)) {
        $dobText = $employee->dob_bn;
    } elseif (!empty($employee->dob)) {
        $dobFormatted = $formatDateBn($employee->dob);
        try {
            $age = \Carbon\Carbon::parse($employee->dob)->age;
            $dobText = $dobFormatted . ($age > 0 ? ' (' . $en2bn($age) . ' বছর)' : '');
        } catch (\Exception $e) {
            $dobText = $dobFormatted;
        }
    }

    // Education
    $eduStr = '-';
    if ($employee->edu_infos && $employee->edu_infos->count() > 0) {
        $highest = $employee->edu_infos->sortByDesc('passing_year')->first();
        if ($highest && !empty($highest->degree_name)) {
            $eduStr = $highest->degree_name . (!empty($highest->major) ? ' (' . $highest->major . ')' : '');
        }
    }

    // Training
    $trainingStr = '-';
    if ($employee->edu_trainings && $employee->edu_trainings->count() > 0) {
        $trainingNames = $employee->edu_trainings->pluck('traning_name')->filter()->toArray();
        if (count($trainingNames) > 0) {
            $trainingStr = implode(', ', $trainingNames);
        }
    }

    // Height (উচ্চতা) — Calculation to CM
    $heightStr = '-';
    if ($health) {
        // 1. Extract raw feet, inches, and cm (support both English & Bangla numbers)
        $rawFeet  = !empty($health->feet)  ? $health->feet  : 0;
        $rawInchi = !empty($health->inchi) ? $health->inchi : 0;
        $rawCm    = !empty($health->cm)    ? $health->cm    : 0;

        $feet  = floatval(preg_replace('/[^0-9.]/', '', (string)$rawFeet));
        $inchi = floatval(preg_replace('/[^0-9.]/', '', (string)$rawInchi));
        $cm    = floatval(preg_replace('/[^0-9.]/', '', (string)$rawCm));

        $totalCm = $cm;

        // 2. If feet or inch are present, calculate cm
        if ($feet > 0 || $inchi > 0) {
            $totalCm = $totalCm + round(($feet * 30.48) + ($inchi * 2.54), 2);
        } 

        // 3. Format and display in Bangla
        if ($totalCm > 0) {
            // Option A: Just the calculated cm value in Bangla (e.g., ১৫৭.৪৮ সে.মি.)
            $heightStr = $en2bn($totalCm) . ' সে.মি.';

            // Option B: If you want both feet-inch and calculated cm together, uncomment below:
            // $feetDisplay = $en2bn((int)$feet);
            // $inchDisplay = $en2bn((int)$inchi);
            // $heightStr = "{$feetDisplay}'-{$inchDisplay}'' (" . $en2bn($totalCm) . " সে.মি.)";
        }
    }

    // Company & Address
    $compName = $company_name_bn ?: ($company_name ?: '');
    $compAddr = $company_address ?: '';
    $compFull = trim($compName . ($compAddr ? ', ' . $compAddr : ''));
    if (empty($compFull)) {
        $compFull = '-';
    }

    // Nominee
    $nominee = '-';
    $contact = $employee->contact_info;
    if ($contact && !empty($contact->emergency_name)) {
        $nominee = $contact->emergency_name . (!empty($contact->emergency_relation) ? ' (' . $contact->emergency_relation . ')' : '');
    } elseif ($references && $references->count() > 0) {
        $firstRef = $references->first();
        if (!empty($firstRef->reference_name)) {
            $nominee = $firstRef->reference_name . (!empty($firstRef->relation) ? ' (' . $firstRef->relation . ')' : '');
        }
    }

    // Blood Group & Health
    $healthStr = '-';
    $bg = $employee->blood_group_bn ?: ($employee->blood_group ?: '');
    $dis = '';
    if ($health && !empty($health->physical_disability)) {
        $dis = $health->physical_disability === 'Yes' ? 'শারীরিক প্রতিবন্ধকতা আছে' : 'শারীরিক প্রতিবন্ধকতা নেই';
    }
    if ($bg && $dis) {
        $healthStr = $bg . ' / ' . $dis;
    } elseif ($bg) {
        $healthStr = $bg;
    } elseif ($dis) {
        $healthStr = $dis;
    }
@endphp

{{-- ══════════════════════════════════════════════
     PAGE 1: প্রথম ও দ্বিতীয় ভাগ
══════════════════════════════════════════════ --}}
<div class="pg">
    <div class="fr">
        <div style="text-align: center">
            <img src="{{ $logoUrl }}" width="34" height="34" alt="প্রতীক" style="display:inline-block;">
            <div style="font-size: 18px; font-weight: 700; margin-top: 6px">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার</div>
            <div style="font-size: 12px">শ্রম ও কর্মসংস্থান মন্ত্রণালয়</div>
            <div style="display: inline-block; margin-top: 6px; padding: 2px 14px; border: 1px solid #d9d7cf; border-radius: 4px; font-size: 8px; color: #a8a29e">
                বাংলাদেশ শ্রম বিধিমালা, ২০১৫ • ফরম নং - ৭ [বিধি ২৩(১) দ্রষ্টব্য]
            </div>
            <div style="font-size: 16px; font-weight: 700; margin-top: 8px; padding: 8px 0; border-top: 1px solid #d9d7cf">
                সার্ভিস বহি (SERVICE BOOK)
            </div>
            <div style="padding: 6px 0; border-top: 1px solid #d9d7cf; border-bottom: 1px solid #d9d7cf">
                বহি নম্বর: <b>{{ $employee->emp_code ? $en2bn($employee->emp_code) : '-' }}</b>
                &nbsp;·&nbsp;
                খোলার তারিখ: <b>{{ $employee->doj_bn ?: ($employee->doj ? $formatDateBn($employee->doj) : '-') }}</b>
            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 14px">
            <div class="box">
                <div class="ph" style="width: 76px; height: 92px; font-size: 30px; color: #064e3b; background: #e7e5dc; overflow: hidden; padding: 0;">
                    @if (!empty($employee->image_path))
                        <img src="{{ asset('public/' . $employee->image_path) }}"
                             onerror="this.onerror=null;this.src='{{ asset('resources/images/appimages/man.png') }}';"
                             style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ mb_substr($employee->full_name_bn ?: ($employee->full_name ?: 'আ'), 0, 1, 'UTF-8') }}
                    @endif
                </div>
                শ্রমিকের সত্যায়িত ছবি
            </div>

            <div class="box">
                <div class="ph" style="width: 130px; height: 66px; margin-top: 12px; margin-bottom: 22px">
                    বাম বৃদ্ধাঙ্গুলির টিপসহি
                </div>
                শ্রমিকের স্বাক্ষর / টিপসহি
            </div>

            <!-- <div class="box" style="background: #fff">
                <div style="height: 80px; font-weight: 400; font-size: 9px; color: #a8a29e; display: flex; justify-content: center;">
                    OFFICIAL SEAL
                </div>
                <div style="border-top: 1px solid #a8a29e; padding-top: 6px">
                    কর্মকর্তার স্বাক্ষর ও সিলমোহর
                </div>
            </div> -->
            <div class="box" style="background: #fff; display: flex; flex-direction: column;">
                <div style="flex: 1; font-weight: 400; font-size: 9px; color: #a8a29e; display: flex; justify-content: center;">
                    OFFICIAL SEAL
                </div>
                <div style="border-top: 1px solid #a8a29e; padding-top: 6px">
                    কর্মকর্তার স্বাক্ষর ও সিলমোহর
                </div>
            </div>
        </div>

        <div class="sec">প্রথম ভাগ: শ্রমিকের সনাক্তকরণের তথ্য</div>
        <table>
            <tr>
                <td class="l">১. শ্রমিকের নাম</td>
                <td colspan="1"><b>{{ $employee->full_name_bn ?: ($employee->full_name ?: '-') }}</b></td>
                <td class="l">২. পিতার নাম</td>
                <td colspan="1">{{ $employee->father_name_bn ?: ($employee->father_name ?: '-') }}</td>
            </tr>
            <tr>
                <td class="l">৩. মাতার নাম</td>
                <td colspan="1">{{ $employee->mother_name_bn ?: ($employee->mother_name ?: '-') }}</td>
                <td class="l">৪. স্বামী/স্ত্রীর নাম</td>
                <td colspan="1">{{ $employee->spouse_name_bn ?: ($employee->spouse_name ?: '-') }}</td>
            </tr>
            <tr>
                <td class="l">৫. স্থায়ী ঠিকানা</td>
                <td colspan="3">{{ $employee->permanent_address_bn ?: ($employee->permanent_address ?: '-') }}</td>
            </tr>
            <tr>
                <td class="l">৬. বর্তমান ঠিকানা</td>
                <td colspan="3">{{ $employee->present_address_bn ?: ($employee->present_address ?: '-') }}</td>
            </tr>
            <tr>
                <td class="l">৭. জন্ম তারিখ ও বয়স</td>
                <td colspan="1" >{{ $dobText }}</td>
                <td class="l">৮. জাতীয় পরিচয়পত্র নং</td>
                <td colspan="1" ><b>{{ $employee->nid_bn ?: ($employee->nid ? $en2bn($employee->nid) : '-') }}</b></td>
            </tr>
            <tr>
                <td class="l">৯. শিক্ষাগত যোগ্যতা</td>
                <td colspan="1">{{ $eduStr }}</td>
                <td class="l">১০. প্রশিক্ষণ ও দক্ষতা</td>
                <td colspan="1">{{ $trainingStr }}</td>
            </tr>
            <tr>
                <td class="l">১১. উচ্চতা</td>
                <td colspan="1" >{{ $heightStr }}</td>
                <td class="l">১২. রক্তের গ্রুপ</td>
                <td colspan="1" >{{ $employee->blood_group_bn ?: ($employee->blood_group ?: '-') }}</td>
            </tr>
            <tr>
                <td class="l">১৩. সনাক্তকরণ চিহ্ন</td>
                <td colspan="1">{{ $health?->distinguish_mark_bn ?: ($health?->distinguish_mark ?: '-') }}</td>
                <td class="l">১৪. বহি খোলার তারিখ</td>
                <td colspan="1" >{{ $employee->doj_bn ?: ($employee->doj ? $formatDateBn($employee->doj) : '-') }}</td>
            </tr>
        </table>

        <div class="sec">দ্বিতীয় ভাগ: মালিক ও চাকরির তথ্য</div>
        <table>
            <tr>
                <td class="l">১. প্রতিষ্ঠানের নাম ও ঠিকানা</td>
                <td colspan="3"><b>{{ $compFull }}</b></td>
            </tr>
            <tr>
                <td class="l">২. কর্তৃপক্ষের নাম</td>
                <td colspan="3">{{ $authority_name_bn ?: ($authority_name ?: '-') }}</td>
            </tr>
            <tr>
                <td class="l">৩. যোগদানের তারিখ</td>
                <td colspan="1"><b>{{ $employee->doj_bn ?: ($employee->doj ? $formatDateBn($employee->doj) : '-') }}</b></td>
                <td class="l">৪. পদবি (Designation)</td>
                <td colspan="1"><b>{{ $employee->designation?->desig_name_bn ?: ($employee->designation?->desig_name ?: '-') }}</b></td>
            </tr>
            <tr>
                <td class="l">৫. মনোনীত ব্যক্তি (নমিনি)</td>
                <td colspan="1">{{ $nominee }}</td>
                <td class="l">৬. রক্তের গ্রুপ ও স্বাস্থ্য</td>
                <td colspan="1">{{ $healthStr }}</td>
            </tr>
        </table>

        <!-- <div class="ft">
            <span>ফরম নং - ৭ • বাংলাদেশ শ্রম বিধিমালা, ২০১৫</span>
            <b>পৃষ্ঠা ১ / ৩</b>
        </div> -->
    </div>
</div>

{{-- ══════════════════════════════════════════════
     PAGE 2+: তৃতীয় ভাগ (সার্ভিস রেকর্ড ও মজুরি) - Chunked (Max 16 rows per page)
══════════════════════════════════════════════ --}}
@php
    // Chunk salary history so maximum 16 rows appear per A4 page
    $salaryChunks = $salaryHistory->count() > 0 ? $salaryHistory->chunk(16) : collect([collect([])]);
@endphp

@foreach ($salaryChunks as $chunkIndex => $chunk)
<div class="pg">
    <div class="fr">
        {{-- Mini Header --}}
        <!-- <div style="display: flex; align-items: center; gap: 10px; padding-bottom: 8px; border-bottom: 1px solid #d9d7cf">
            <img src="{{ $logoUrl }}" width="26" height="26" alt="প্রতীক">
            <b style="flex: 1; font-size: 10px">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার • শ্রম ও কর্মসংস্থান মন্ত্রণালয়</b>
            <b>সার্ভিস বহি নং: {{ $employee->emp_code ? $en2bn($employee->emp_code) : '-' }}</b>
        </div> -->

        <div class="sec" style="margin-top: 14px">
            তৃতীয় ভাগ: সার্ভিস রেকর্ড ও মজুরি সংক্রান্ত তথ্য (SERVICE RECORD &amp; WAGES)
            @if ($salaryChunks->count() > 1)
                <span style="font-size: 9px; font-weight: normal;">(অংশ {{ $en2bn($chunkIndex + 1) }})</span>
            @endif
        </div>

        <table style="font-size: 9.5px">
            <thead>
                <tr>
                    <th>বছর / মেয়াদ</th>
                    <th>কার্যকর তারিখ</th>
                    <th>চাকরির পদ</th>
                    <th>কার্ড নং</th>
                    <th>মূল মজুরি</th>
                    <th>বাড়ি ভাড়া</th>
                    <th>চিকিৎসা</th>
                    <th>যাতায়াত</th>
                    <th>বার্ষিক ইনক্রিমেন্ট বিবরণ / সার্ভিস মন্তব্য</th>
                    <th>মোট গ্রস</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $ordinals = [
                        1 => '১ম', 2 => '২য়', 3 => '৩য়', 4 => '৪র্থ', 5 => '৫ম',
                        6 => '৬ষ্ঠ', 7 => '৭ম', 8 => '৮ম', 9 => '৯ম', 10 => '১০ম',
                        11 => '১১তম', 12 => '১২তম', 13 => '১৩তম', 14 => '১৪তম', 15 => '১৫তম',
                        16 => '১৬তম', 17 => '১৭তম', 18 => '১৮তম', 19 => '১৯তম', 20 => '২০তম',
                    ];
                @endphp
                @forelse ($chunk as $row)
                    @php
                        // Calculate global index across chunks
                        $globalIdx = ($chunkIndex * 16) + $loop->index;
                        $yearNum = $globalIdx + 1;
                        $ordinal = $ordinals[$yearNum] ?? ($en2bn($yearNum) . 'তম');
                        $calYear = $row->effective_from ? \Carbon\Carbon::parse($row->effective_from)->format('Y') : null;
                        $isCurrent = $calYear && $calYear == date('Y');
                        $yearDisplay = $ordinal . ' বছর' . ($calYear ? '<br><span style="font-size: 9px">(' . $en2bn($calYear) . ($isCurrent ? ' - চলতি বছর' : '') . ')</span>' : '');

                        $effDateBn = $row->effective_from ? $formatDateBn($row->effective_from) : '-';
                        $desigBn = $employee->designation?->desig_name_bn ?: ($employee->designation?->desig_name ?: '-');
                        $cardNo = $employee->emp_code ? $en2bn($employee->emp_code) : ($employee->machine_id ? $en2bn($employee->machine_id) : '-');

                        $items = $salaryDetails->get($row->id, collect());
                        $basic = $items->first(fn($i) => $i->type == 1 || stripos($i->item_name, 'basic') !== false || mb_stripos($i->item_name, 'মূল') !== false);
                        $house = $items->first(fn($i) => stripos($i->item_name, 'house') !== false || stripos($i->item_name, 'rent') !== false || mb_stripos($i->item_name, 'বাড়ি') !== false);
                        $medical = $items->first(fn($i) => stripos($i->item_name, 'medical') !== false || mb_stripos($i->item_name, 'চিকিৎসা') !== false);
                        $conveyance = $items->first(fn($i) => stripos($i->item_name, 'conveyance') !== false || stripos($i->item_name, 'transport') !== false || mb_stripos($i->item_name, 'যাতায়াত') !== false);

                        $basicAmt = $basic ? '৳ ' . $en2bn(number_format($basic->amount)) : '-';
                        $houseAmt = $house ? '৳ ' . $en2bn(number_format($house->amount)) : '-';
                        $medAmt = $medical ? '৳ ' . $en2bn(number_format($medical->amount)) : '-';
                        $convAmt = $conveyance ? '৳ ' . $en2bn(number_format($conveyance->amount)) : '-';

                        // $inc = $row->increment_amount ?? 0;
                        // $incDesc = $globalIdx == 0 ? ($row->entry_type == 'initial' ? 'প্রারম্ভিক নিয়োগ' : ($row->entry_type ?: 'যোগদানকালীন মজুরি')) : ($inc > 0 ? 'বার্ষিক ইনক্রিমেন্ট: ' . $en2bn(number_format($inc)) : ($row->entry_type ?: '-'));
                        // $grossAmt = $row->gross_salary ? '৳ ' . $en2bn(number_format($row->gross_salary)) : '-';

                        $inc = $row->increment_amount ?? 0;

                        // 1. Normalize entry_type: trim whitespace and convert to lowercase
                        $normalizedType = strtolower(trim($row->entry_type ?? ''));

                        // 2. Case-insensitive mapping table (handles both 'increment' and 'increament' spellings)
                        $entryTypeMap = [
                            'initial'                 => 'প্রারম্ভিক নিয়োগ',
                            'yearly increment'        => 'বার্ষিক ইনক্রিমেন্ট',
                            'yearly increament'       => 'বার্ষিক ইনক্রিমেন্ট',
                            'special review'          => 'বিশেষ বিবেচনা',
                            'confirmation increment'  => 'স্থায়ীকরণ ইনক্রিমেন্ট',
                            'confirmation increament' => 'স্থায়ীকরণ ইনক্রিমেন্ট',
                        ];

                        // 3. Resolve Bangla label or fallback to original text
                        $typeBn = $entryTypeMap[$normalizedType] ?? ($row->entry_type ?: '-');

                        // 4. Construct description based on row position and increment amount
                        if ($globalIdx == 0) {
                            // First record (joining/initial entry)
                            $incDesc = ($typeBn === '-' || empty($row->entry_type)) ? 'যোগদানকালীন মজুরি' : $typeBn;
                        } else {
                            // Subsequent records: show Bangla type along with increment amount (if > 0)
                            if ($inc > 0) {
                                $incDesc = $typeBn . ': ' . $en2bn(number_format($inc));
                            } else {
                                $incDesc = $typeBn;
                            }
                        }

                        $grossAmt = $row->gross_salary ? '৳ ' . $en2bn(number_format($row->gross_salary)) : '-';
                    @endphp
                    <tr>
                        <td><b>{!! $yearDisplay !!}</b></td>
                        <td class="c">{{ $effDateBn }}</td>
                        <td class="c"><b>{{ $desigBn }}</b></td>
                        <td class="c" style="font-size: 9px">{{ $cardNo }}</td>
                        <td class="r">{{ $basicAmt }}</td>
                        <td class="r">{{ $houseAmt }}</td>
                        <td class="r">{{ $medAmt }}</td>
                        <td class="r">{{ $convAmt }}</td>
                        <td style="font-size: 9px">{{ $incDesc }}</td>
                        <td class="r" style="background: #f7f6f2"><b>{{ $grossAmt }}</b></td>
                    </tr>
                @empty
                    <tr>
                        <td class="c" colspan="10">-</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endforeach

{{-- ══════════════════════════════════════════════
     PAGE 3+: ৪র্থ ভাগ (ছুটির রেকর্ড) - Chunked (Max 16 rows per page)
══════════════════════════════════════════════ --}}
@php
    // প্রতি পেজে ১৬টি করে ছুটির রেকর্ড
    $leaveChunks = $leaves->count() > 0 ? $leaves->chunk(16) : collect([collect([])]);
@endphp

@foreach ($leaveChunks as $leaveChunkIndex => $leaveChunk)
<div class="pg">
    <div class="fr">
        <div class="sec" style="margin-top: 14px">
            চতুর্থ ভাগ: ছুটির রেকর্ড (LEAVE RECORDS)
            @if ($leaveChunks->count() > 1)
                <span style="font-size: 9px; font-weight: normal;">(অংশ {{ $en2bn($leaveChunkIndex + 1) }})</span>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th >ভোগকৃত বার্ষিক ছুটির বিবরণ</th>
                    <th >অভোগকৃত পাওনা</th>
                    <th >নগদায়নকৃত ছুটির বিবরণ</th>
                    <th >মালিকের স্বাক্ষর</th>
                    <th >শ্রমিকের স্বাক্ষর / টিপসহি</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leaveChunk as $leave)
                    @php
                        $fDate = $leave->from_date ? $formatDateBn($leave->from_date) : '-';
                        $tDate = $leave->to_date ? $formatDateBn($leave->to_date) : '-';
                        $days = $leave->days_count ? $en2bn($leave->days_count) : '-';
                        $desc = $fDate . ' হইতে ' . $tDate . ' (' . $days . ' দিন)';
                        /* if (!empty($leave->leave_name)) {
                            $desc .= ' - ' . $leave->leave_name;
                        }*/
                    @endphp
                    <tr>
                        <td class="c">{{ $desc }}</td>
                        <td class="c"><b>-</b></td>
                        <td class="c">প্রযোজ্য নহে</td>
                        <!-- <td class="c" style="color: #57534e">[স্বাক্ষরিত]</td>
                        <td class="c" style="color: #57534e">[টিপসহি]</td> -->
                        <td></td>
                        <td></td>
                    </tr>
                @empty
                    <!-- <tr>
                        <td class="c" colspan="5">-</td>
                    </tr> -->
                    <tr>
                        <td class="c">-</td>
                        <td class="c">-</td>
                        <td class="c">-</td>
                        <td class="c" style="color: #57534e">-</td>
                        <td class="c" style="color: #57534e">-</td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endforeach

{{-- ══════════════════════════════════════════════
     FINAL PAGE: ৫ম ভাগ (আচরণের রেকর্ড ও চূড়ান্ত স্বাক্ষর)
══════════════════════════════════════════════ --}}
<div class="pg">
    <div class="fr">
        <div class="sec" style="margin-top: 14px">পঞ্চম ভাগ: আচরণের রেকর্ড (CONDUCT RECORD)</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%">ক্রমিক</th>
                    <th style="width: 15%">তারিখ</th>
                    <th>আচরণ বিষয়ক বিবরণ / প্রশংসা ও মূল্যায়ন</th>
                    <th style="width: 22%">কর্মকর্তার স্বাক্ষর ও সিল</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($conducts as $cIdx => $conduct)
                    <tr>
                        <td class="c">{{ $en2bn($cIdx + 1) }}</td>
                        <td class="c">{{ $formatDateBn($conduct['date']) }}</td>
                        <td>{{ $conduct['note'] }}</td>
                        <td class="c" style="color: #57534e">{{ $conduct['signed_by'] }}</td>
                    </tr>
                @empty
                    <!-- <tr>
                        <td class="c" colspan="4">-</td>
                    </tr> -->
                    <tr>
                        <td class="c">-</td>
                        <td class="c">-</td>
                        <td class="c">-</td>
                        <td class="c" style="color: #57534e">-</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- সরকারি সংরক্ষণ নির্দেশিকা --}}
        <div style="margin-top: 24px; padding: 10px 14px; background: #f5f4ef; border: 1px solid #d9d7cf; border-radius: 3px; font-size: 10px">
            <b>আইনসম্মত প্রত্যয়ন &amp; সংরক্ষণ নির্দেশিকা:</b>
            বাংলাদেশ শ্রম বিধিমালা, ২০১৫ এর বিধি ২৩(১) ও ফরম নং-৭ মোতাবেক এই সার্ভিস বহি প্রস্তুত ও হালনাগাদকৃত।
        </div>

        {{-- মূল স্বাক্ষর ব্লক (পেজের নিচে ফিক্সড) --}}
        <div style="position: absolute; left: 34px; right: 34px; bottom: 44px; display: flex; gap: 60px; text-align: center; font-size: 10px">
            <div style="flex: 1; border-top: 1px solid #a8a29e; padding-top: 6px">
                <b>শ্রমিকের স্বাক্ষর / বাম বৃদ্ধাঙ্গুলির টিপসহি</b><br>
                {{ $employee->full_name_bn ?: ($employee->full_name ?: '-') }} • তারিখ: {{ $employee->doj_bn ?: ($employee->doj ? $formatDateBn($employee->doj) : '-') }}
            </div>
            <div style="flex: 1; border-top: 1px solid #a8a29e; padding-top: 6px">
                <b>মালিক / ক্ষমতাপ্রাপ্ত কর্মকর্তার স্বাক্ষর ও সিলমোহর</b><br>
                {{ $company_name_bn ?: ($company_name ?: '-') }}
            </div>
        </div>
    </div>
</div>


<!-- <script>
    (function () {
        // Bengali numeral converter
        const en2bn = (num) => String(num).replace(/[0-9]/g, (d) => "০১২৩৪৫৬৭৮৯"[d]);

        function renderDynamicFooters() {
            // Find all page containers
            const pages = document.querySelectorAll('.pg');
            const totalPages = pages.length;

            pages.forEach((page, index) => {
                const currentPage = index + 1;
                const frame = page.querySelector('.fr') || page;

                // Remove old footer if it exists
                const existingFt = frame.querySelector('.ft');
                if (existingFt) {
                    existingFt.remove();
                }

                // Create dynamic footer
                const ft = document.createElement('div');
                ft.className = 'ft';
                
                const isLastPage = (currentPage === totalPages);
                const pageLabel = `পৃষ্ঠা ${en2bn(currentPage)} / ${en2bn(totalPages)}${isLastPage ? ' (সমাপ্ত)' : ''}`;

                ft.innerHTML = `
                    <span>ফরম নং - ৭ • বাংলাদেশ শ্রম বিধিমালা, ২০১৫</span>
                    <b>${pageLabel}</b>
                `;

                // Append at the bottom of the frame
                frame.appendChild(ft);
            });
        }

        // Run on page load
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderDynamicFooters);
        } else {
            renderDynamicFooters();
        }

        // Also ensure footers are fresh right before print triggers
        window.addEventListener('beforeprint', renderDynamicFooters);
    })();
</script> -->

<script>
    (function () {
        const en2bn = (num) => String(num).replace(/[0-9]/g, (d) => "০১২৩৪৫৬৭৮৯"[d]);

        
        const headerHTML = `
            <div class="mini-header" style="display: flex; align-items: center; gap: 10px; padding-bottom: 8px; border-bottom: 1px solid #d9d7cf; margin-bottom: 10px;">
                <img src="{{ $logoUrl }}" width="26" height="26" alt="প্রতীক">
                <b style="flex: 1; font-size: 10px">গণপ্রজাতন্ত্রী বাংলাদেশ সরকার • শ্রম ও কর্মসংস্থান মন্ত্রণালয়</b>
                <b>সার্ভিস বহি নং: {{ $employee->emp_code ? $en2bn($employee->emp_code) : '-' }}</b>
            </div>
        `;

        function renderDynamicHeadersAndFooters() {
            const pages = document.querySelectorAll('.pg');
            const totalPages = pages.length;

            pages.forEach((page, index) => {
                const currentPage = index + 1;
                const frame = page.querySelector('.fr') || page;

                if (index > 0) {
                    const existingHdr = frame.querySelector('.mini-header');
                    if (existingHdr) {
                        existingHdr.remove();
                    }

                    frame.insertAdjacentHTML('afterbegin', headerHTML);
                }

                const existingFt = frame.querySelector('.ft');
                if (existingFt) {
                    existingFt.remove();
                }

                const ft = document.createElement('div');
                ft.className = 'ft';
                
                const isLastPage = (currentPage === totalPages);
                const pageLabel = `পৃষ্ঠা ${en2bn(currentPage)} / ${en2bn(totalPages)}${isLastPage ? ' (সমাপ্ত)' : ''}`;

                ft.innerHTML = `
                    <span>ফরম নং - ৭ • বাংলাদেশ শ্রম বিধিমালা, ২০১৫</span>
                    <b>${pageLabel}</b>
                `;

                frame.appendChild(ft);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderDynamicHeadersAndFooters);
        } else {
            renderDynamicHeadersAndFooters();
        }

        window.addEventListener('beforeprint', renderDynamicHeadersAndFooters);
    })();
</script>

</body>
</html>