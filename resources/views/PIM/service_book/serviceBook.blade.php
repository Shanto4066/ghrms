<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>সার্ভিস বই – {{ $employee->emp_code ?? '' }}</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap">
<style>
    :root {
        --green: #405b4c;
        --paper: #fbfaf6;
        --ink: #1d2a23;
        --line: #9aa89f;
        --soft: #e8ede9;
        --desk: #d9ddd9;
    }
    * {
        box-sizing: border-box;
    }
    body {
        margin: 0;
        background: var(--desk);
        color: var(--ink);
        font-family: "Noto Sans Bengali", "Kalpurush", "Nirmala UI", sans-serif;
        line-height: 1.6;
        padding: 24px 12px;
    }
    .page {
        width: 148mm;
        min-height: 210mm;
        margin: 0 auto 24px;
        background: var(--paper);
        padding: 12mm 10mm 14mm;
        position: relative;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
        display: flex;
        flex-direction: column;
        max-width: 100%;
    }
    .page.cover {
        background: var(--green);
        color: #f3f6f3;
        justify-content: center;
        text-align: center;
        border: 0;
    }
    .page.cover::before {
        content: "";
        position: absolute;
        inset: 6mm;
        border: 3px double #e6ece7;
        pointer-events: none;
    }
    .cover h1 {
        font-size: 2rem;
        margin: 0.4rem 0;
    }
    .cover .meta {
        border: 1px solid #e6ece7;
        text-align: left;
        margin: 1.6rem 8mm 0;
        padding: 1rem 1.2rem;
    }
    .cover .meta p {
        margin: 0.35rem 0;
    }
    .sub {
        opacity: 0.85;
        font-size: 0.78rem;
    }
    .hd {
        font-size: 0.78rem;
        color: var(--ink);
        border-bottom: 1.5px solid var(--ink);
        padding-bottom: 4px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        font-weight: 700;
    }
    h2 {
        font-size: 1.02rem;
        margin: 0.2rem 0 0.7rem;
        font-weight: 700;
        color: var(--ink);
    }
    .num {
        font-family: "Times New Roman", serif;
        font-weight: 700;
    }
    dl.id {
        margin: 0;
        font-size: 0.71rem;
    }
    dl.id div {
        display: block;
        padding: 2.8px 0;
        border-bottom: 1px dotted var(--line);
        line-height: 1.45;
    }
    dl.id dt {
        display: inline;
        color: #4b5a51;
        font-weight: 400;
    }
    dl.id dd {
        display: inline;
        margin: 0;
        font-weight: 700;
        color: var(--ink);
    }
    /* .idwrap {
        display: grid;
        grid-template-columns: 1fr 31mm;
        gap: 12px;
        align-items: start;
    } */
    .idwrap {
        position: relative;
        padding-right: 36mm; /* Reserves exact space for the side box + gap */
        display: block;      /* No longer relies on grid stretching */
    }
    .side {
        position: absolute;
        top: 0;
        right: 0;
        width: 31mm;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    /* .side {
        display: flex;
        flex-direction: column;
        gap: 8px;
        position: sticky;
        top: 0;
    } */
    @media (max-width: 420px) {
        .idwrap {
            grid-template-columns: 1fr;
        }
        .side {
            flex-direction: row;
        }
        .side .box {
            flex: 1;
        }
    }
    .box {
        border: 1px dashed var(--line);
        min-height: 40mm;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-size: 0.72rem;
        color: #66756c;
        padding: 6px;
    }
    .side .box-photo {
        height: 38mm;
        min-height: 38mm;
    }
    .side .box-thumb {
        height: 28mm;
        min-height: 28mm;
    }

    /* Page 1 Signature Section */
    .p1-sign {
        margin-top: auto;
        padding-top: 18px;
    }
    .p1-sign-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 28px;
    }
    .p1-sign-col {
        text-align: center;
    }
    .p1-sign-line {
        border-top: 1.8px solid var(--ink);
        margin-bottom: 6px;
    }
    .p1-sign-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--ink);
    }
    .p1-sign-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        font-size: 0.78rem;
        color: var(--ink);
    }
    .page[data-sb-section] {
        height: 210mm;
        min-height: 210mm;
        max-height: 210mm;
        overflow: hidden;
    }
    .page[data-sb-section] .hd,
    .page[data-sb-section] h2,
    .page[data-sb-section] .note,
    .page[data-sb-section] .sign {
        flex-shrink: 0;
    }
    .page[data-sb-section] .wide {
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
        margin-bottom: 6px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.5rem;
        table-layout: fixed;
    }
    th,
    td {
        border: 1px solid var(--line);
        padding: 4px 3px;
        vertical-align: top;
        text-align: left;
        overflow-wrap: break-word;
        word-wrap: break-word;
    }
    th {
        background: var(--soft);
        font-weight: 600;
    }
    td.c,
    th.c {
        text-align: center;
    }
    th small {
        display: block;
        font-weight: 400;
        color: #55645b;
    }
    .sign {
        margin-top: auto;
        padding-top: 10px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        font-size: 0.78rem;
        border-top: 1px solid var(--line);
    }
    .sign em {
        font-style: italic;
        font-weight: 600;
    }
    .note {
        font-size: 0.76rem;
        margin-top: 8px;
        color: #4b5a51;
    }
    ol.rules {
        padding-left: 1.2rem;
        font-size: 0.9rem;
    }
    ol.rules li {
        margin: 0.5rem 0;
    }
    .center {
        text-align: center;
    }
    #sb-overflow-warning {
        display: none;
        position: sticky;
        top: 0;
        left: 0;
        right: 0;
        width: 148mm;
        max-width: 100%;
        margin: 0 auto 14px;
        background: #fef3c7;
        color: #78350f;
        border: 1px solid #f59e0b;
        border-left: 4px solid #d97706;
        border-radius: 4px;
        padding: 10px 14px;
        z-index: 9999;
        font-size: 0.76rem;
        line-height: 1.45;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
    }
    #sb-overflow-warning .sb-warn-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }
    #sb-overflow-warning .sb-warn-close {
        background: none;
        border: 0;
        color: #78350f;
        font-size: 1rem;
        line-height: 1;
        cursor: pointer;
        padding: 0 4px;
    }
    #sb-overflow-warning ul {
        margin: 4px 0 6px 18px;
        padding: 0;
    }
    @media print {
        body {
            background: none;
            padding: 0;
        }
        #sb-overflow-warning {
            display: none !important;
        }
        .page {
            margin: 0;
            box-shadow: none;
            break-after: page;
            page-break-after: always;
            width: 148mm;
            height: 210mm;
            min-height: 0;
            overflow: hidden;
        }
        .page:last-child {
            break-after: auto;
            page-break-after: auto;
        }
        .wide,
        .page[data-sb-section] .wide {
            overflow: hidden;
        }
        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @page {
            size: A5;
            margin: 0;
        }
    }
    @media screen and (max-width: 560px) {
        .page {
            padding: 10mm 5mm;
        }
        table {
            font-size: 0.4rem;
        }
        .wide,
        .page[data-sb-section] .wide {
            overflow-x: auto;
            overflow-y: hidden;
        }
    }
</style>

</head>
<body>

<div id="sb-overflow-warning" role="alert">
    <div class="sb-warn-head">
        <strong>⚠ সার্ভিস বুক সতর্কতা (Section Capacity Notice):</strong>
        <button type="button" class="sb-warn-close" aria-label="Close" onclick="this.closest('#sb-overflow-warning').style.display='none'">&times;</button>
    </div>
    <ul id="sb-overflow-msg"></ul>
    <small>নির্ধারিত পৃষ্ঠার সীমা অতিক্রম করা যাবে না। অনুগ্রহ করে মূল তথ্য যাচাই করুন।</small>
</div>

@php
    // ═══════════════════════════════════════════════
    //  HELPER FUNCTIONS
    // ═══════════════════════════════════════════════
    $en2bn = function ($number) {
        if ($number === null || $number === '') return '—';
        $en = ['0','1','2','3','4','5','6','7','8','9'];
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯'];
        return str_replace($en, $bn, (string) $number);
    };

    $formatDateBn = function ($date) use ($en2bn) {
        if (!$date) return '—';
        try {
            return $en2bn(\Carbon\Carbon::parse($date)->format('d/m/Y'));
        } catch (\Exception $e) {
            return $en2bn($date);
        }
    };

    // ═══════════════════════════════════════════════
    //  DATA PREPARATION
    // ═══════════════════════════════════════════════
    $empName = $employee->full_name_bn ?: ($employee->full_name ?: '—');
    // $bookNo  = $employee->emp_code ?: '—';
    $bookNo = !empty($serviceBook?->book_no)
        ? $serviceBook->book_no
        : ($employee->emp_code ?: '—');

    // Date of Joining
    $dojText = $employee->doj_bn ?: ($employee->doj ? $formatDateBn($employee->doj) : '—');

    // Service Book Opening Date (actual sb_books.opened_on, fallback to DOJ)
    $bookOpenDateText = !empty($serviceBook?->opened_on)
        ? $formatDateBn($serviceBook->opened_on)
        : $dojText;

    // Date of Birth & Age
    $dobText = '—';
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
    $eduStr = '—';
    if ($employee->edu_infos && $employee->edu_infos->count() > 0) {
        $highest = $employee->edu_infos->sortByDesc('passing_year')->first();
        /* if ($highest && !empty($highest->degree_name)) {
            $eduStr = $highest->degree_name . (!empty($highest->major) ? ' (' . $highest->major . ')' : '');
        }*/

        if ($highest) {
            $degreeName = !empty($highest->degree_name_bn)
                ? $highest->degree_name_bn
                : $highest->degree_name;

            $major = !empty($highest->major_bn)
                ? $highest->major_bn
                : $highest->major;

            if (!empty($degreeName)) {
                $eduStr = $degreeName . (!empty($major) ? ' (' . $major . ')' : '');
            }
        }
    }

    // Training
    $trainingStr = '—';
    /* if ($employee->edu_trainings && $employee->edu_trainings->count() > 0) {
        $names = $employee->edu_trainings->pluck('traning_name')->filter()->toArray();
        if (count($names) > 0) $trainingStr = implode(', ', $names);
    }*/

    if ($employee->edu_trainings && $employee->edu_trainings->count() > 0) {
        $names = $employee->edu_trainings->map(function ($training) {
            return !empty($training->traning_name_bn)
                ? $training->traning_name_bn
                : $training->traning_name;
        })->filter()->toArray();

        if (count($names) > 0) {
            $trainingStr = implode(', ', $names);
        }
    }

    // Height
    $heightStr = '—';
    
    if ($health) {
        $cmValue = !empty($health->cm_bn) ? $health->cm_bn : $health->cm;

        if (!empty($cmValue)) {
            $heightStr = $cmValue;
        }
    }

    // Company
    $compName    = $company_name_bn ?: ($company_name ?: '');
    $compAddr    = $company_address ?: '';
    $compFull    = trim($compName . ($compAddr ? ', ' . $compAddr : ''));
    $compDisplay = $compName ?: '—';
    if (empty($compFull)) $compFull = '—';

    // Authority
    $authorityDisplay = $authority_name_bn ?: ($authority_name ?: '—');

    // Nominee
    $nominee = '—';
    $contact = $employee->contact_info;
    if ($contact && !empty($contact->emergency_name)) {
        $nominee = $contact->emergency_name . (!empty($contact->emergency_relation) ? ' (' . $contact->emergency_relation . ')' : '');
    } elseif ($references && $references->count() > 0) {
        $firstRef = $references->first();
        if (!empty($firstRef->reference_name)) {
            $nominee = $firstRef->reference_name . (!empty($firstRef->relation) ? ' (' . $firstRef->relation . ')' : '');
        }
    }

    // Blood group
    $bloodGroup = $employee->blood_group_bn ?: ($employee->blood_group ?: '—');

    // Designation
    $desigBn = $employee->designation?->desig_name_bn ?: ($employee->designation?->desig_name ?: '—');
    $cardNo  = $employee->emp_code ?: ($employee->machine_id ?: '—');

    // ═══════════════════════════════════════════════
    //  FIXED PAGE ALLOCATIONS & FLAT DATA PREPARATION
    //  Fixed 16-page booklet: Pg1 identity, Pg2-5 owner,
    //  Pg6-9 wages, Pg10-13 leave, Pg14-16 conduct
    // ═══════════════════════════════════════════════
    $ownerPageCount   = 4;
    $wagesPageCount   = 4;
    $leavePageCount   = 4;
    $conductPageCount = 3;

    // Page number offsets
    $ownerStart   = 2;
    $wagesStart   = $ownerStart + $ownerPageCount;
    $leaveStart   = $wagesStart + $wagesPageCount;
    $conductStart = $leaveStart + $leavePageCount;
    $totalPages   = $conductStart + $conductPageCount - 1;

    // 1. Owner data (single current company entry)
    /*$ownerRows = collect([
        [
            'company'   => $compFull,
            'authority' => $authorityDisplay,
            'join_date' => $dojText,
            'end_date'  => '-',
            'reason'    => '-',
        ]
    ]);*/

    $ownerRows = collect($ownerHistory ?? [])->map(function ($item) use ($formatDateBn) {
        $name = $item['company_name_bn'] ?: ($item['company_name'] ?: '');
        $addr = $item['company_address'] ?: '';
        $full = trim($name . ($addr ? ', ' . $addr : '')) ?: '—';

        return [
            'company'   => $full,
            'authority' => $item['authority_name_bn'] ?: ($item['authority_name'] ?: '—'),
            'join_date' => !empty($item['joining_date']) ? $formatDateBn($item['joining_date']) : '—',
            'end_date'  => '-',
            'reason'    => '-',
        ];
    });

    // 2. Wages & Allowances data
    $wagesRows = collect();
    foreach ($salaryHistory as $row) {
        $items = $salaryDetails->get($row->id, collect());

        // 1. Basic Salary (মূল মজুরি)
        $basicSum = $items->filter(fn($i) =>
            stripos($i->item_name, 'basic') !== false ||
            mb_stripos($i->item_name, 'মূল') !== false ||
            (isset($i->code) && strtoupper($i->code) === 'BS')
        )->sum('amount');

        // 2. House Rent (বাড়িভাড়া)
        $houseSum = $items->filter(fn($i) =>
            stripos($i->item_name, 'house') !== false ||
            stripos($i->item_name, 'rent') !== false ||
            mb_stripos($i->item_name, 'বাড়ি') !== false ||
            (isset($i->code) && strtoupper($i->code) === 'HRA')
        )->sum('amount');

        // 3. Medical Allowance (চিকিৎসা)
        $medSum = $items->filter(fn($i) =>
            stripos($i->item_name, 'medical') !== false ||
            mb_stripos($i->item_name, 'চিকিৎসা') !== false ||
            (isset($i->code) && strtoupper($i->code) === 'MA')
        )->sum('amount');

        // 5. Other Allowances (অন্যান্য ভাতা - কলাম ৪)
        $otherAllowanceSum = $items->filter(function ($i) {
            if ((int)$i->type === 2) return true;
            $name = $i->item_name;
            $isCore = (
                stripos($name, 'basic') !== false || mb_stripos($name, 'মূল') !== false ||
                stripos($name, 'house') !== false || stripos($name, 'rent') !== false || mb_stripos($name, 'বাড়ি') !== false ||
                stripos($name, 'medical') !== false || mb_stripos($name, 'চিকিৎসা') !== false ||
                stripos($name, 'bonus') !== false || mb_stripos($name, 'বোনাস') !== false
            );
            return !$isCore && (int)$i->type !== 3;
        })->sum('amount');

        // 6. Provident Fund (প্রভিডেন্ড ফান্ড - কলাম ৫, ৬, ৭)
        $workerPfSum = $items->filter(fn($i) =>
            (int)$i->type === 3 && (
                stripos($i->item_name, 'pf') !== false ||
                stripos($i->item_name, 'provident') !== false ||
                mb_stripos($i->item_name, 'ভবিষ্য') !== false ||
                mb_stripos($i->item_name, 'তহবিল') !== false
            )
        )->sum('amount');

        $employerPfSum    = $workerPfSum;
        $totalPfSum       = $workerPfSum + $employerPfSum;
        $allDeductionsSum = $items->filter(fn($i) => (int)$i->type === 3)->sum('amount');

        $basicAmt      = $basicSum > 0          ? $en2bn(number_format($basicSum, 0))          : '—';
        $houseAmt      = $houseSum > 0          ? $en2bn(number_format($houseSum, 0))          : '—';
        $medAmt        = $medSum > 0            ? $en2bn(number_format($medSum, 0))            : '—';
        $allowAmt      = $otherAllowanceSum > 0 ? $en2bn(number_format($otherAllowanceSum, 0)) : '—';
        $totalPf       = $totalPfSum > 0        ? $en2bn(number_format($totalPfSum, 0))        : '—';
        $employerPf    = $employerPfSum > 0     ? $en2bn(number_format($employerPfSum, 0))     : '—';
        $allDeductions = $allDeductionsSum > 0  ? $en2bn(number_format($allDeductionsSum, 0))  : '—';
        $workerpf      = $workerPfSum > 0       ? $en2bn(number_format($workerPfSum, 0))       : '—';


        $effDate      = $row->effective_from ? $formatDateBn($row->effective_from) : '—';
        $rowDesigBn   = !empty($row->desig_name_bn) ? $row->desig_name_bn : (!empty($row->desig_name) ? $row->desig_name : $desigBn);
        $rowCardNo    = !empty($row->emp_code) ? $row->emp_code : $cardNo;
        $desigAndCard = $rowDesigBn . ' / ' . $en2bn($rowCardNo);

        $wagesRows->push([
            'effDate'       => $effDate,
            'desigAndCard'  => $desigAndCard,
            'basicAmt'      => $basicAmt,
            'houseAmt'      => $houseAmt,
            'medAmt'        => $medAmt,
            'bonus'         => '—',
            'allowAmt'      => $allowAmt,
            'totalPf'       => $totalPf,
            'allDeductions' => $workerpf,
            'employerPf'    => $employerPf,
        ]);
    }

    // 3. Leave data
    $leaveRows = collect();
    if (isset($yearlyLeaveRecords) && $yearlyLeaveRecords->count() > 0) {
        foreach ($yearlyLeaveRecords as $row) {
            $fDate   = $row->from_date ? $formatDateBn($row->from_date) : '—';
            $tDate   = $row->to_date   ? $formatDateBn($row->to_date)   : '—';
            $alloc   = $en2bn($row->allocation);
            $balance = $en2bn($row->balance);

            $leaveRows->push([
                'from_date'   => $fDate,
                'to_date'     => $tDate,
                'total'       => ($row->leave_name_bn ?: $row->leave_name) . ' (' . $alloc . ')',
                'unavailed'   => $balance,
                'encash_days' => '—',
                'encash_date' => '—',
                'remaining'   => $balance,
            ]);
        }
    }

    // 4. Conduct data
    $conductRows = collect();
    if (isset($conducts) && $conducts->count() > 0) {
        foreach ($conducts as $conduct) {
            $conductRows->push([
                'date'      => $formatDateBn($conduct['date']),
                'note'      => $conduct['note'],
                'signed_by' => $conduct['signed_by'],
            ]);
        }
    }

    $sbData = [
        'owner'   => $ownerRows->values(),
        'wages'   => $wagesRows->values(),
        'leave'   => $leaveRows->values(),
        'conduct' => $conductRows->values(),
    ];
@endphp

<script id="sb-data" type="application/json">@json($sbData)</script>


{{-- ═══════════════════════════════════════════════
     FRONT COVER
═══════════════════════════════════════════════ --}}
<section class="page cover">
    <p class="sub">ফরম-৭ [বিধি ২০(১) দ্রষ্টব্য]</p>
    <h1>সার্ভিস বই</h1>
    <p class="sub">বাংলাদেশ শ্রম আইন, ২০০৬ এর ধারা ৬ ও ৭</p>
    <div class="meta">
        <p>বই নং: <span class="num">{{ $bookNo }}</span></p>
        <p>শ্রমিকের নাম: {{ $empName }}</p>
        <p>প্রতিষ্ঠান: {{ $compDisplay }}</p>
        <p>খোলার তারিখ: {{ $bookOpenDateText }}</p>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     INSIDE FRONT COVER
═══════════════════════════════════════════════ --}}
<section class="page">
    <h2 class="center" style="margin-top:30mm">মলাটের ভেতরের পাতা</h2>
    <h2>এই বই সম্পর্কে</h2>
    <p>এই সার্ভিস বই মালিকের খরচে দেওয়া হয়েছে এবং চাকরি চলাকালে মালিকের হেফাজতে থাকবে। চাকরি শেষ হলে বইটি শ্রমিককে ফেরত দেওয়া হবে।</p>
    <p>শ্রমিক নিজ খরচে বইয়ের একটি অনুলিপি রাখতে পারেন।</p>
    <p class="note">ছাপা {{ $en2bn($totalPages) }} পৃষ্ঠা (পৃ. ১–{{ $en2bn($totalPages) }}) মলাট বাদে গণনা</p>
</section>


{{-- ═══════════════════════════════════════════════
     PAGE 1: প্রথম অংশ — শ্রমিকের পরিচিতি
═══════════════════════════════════════════════ --}}
<section class="page">
    <div class="hd">
        <span>সার্ভিস বই · ফরম-৭</span>
        <span>বই নং: <span class="num">{{ $bookNo }}</span></span>
    </div>
    <h2>প্রথম অংশ: শ্রমিকের পরিচিতি</h2>
    <div class="idwrap">
        <dl class="id">
            <div>
                <dt>১. শ্রমিকের নাম:</dt>
                <dd>{{ $empName }}</dd>
            </div>
            <div>
                <dt>২. পিতার নাম:</dt>
                <dd>{{ $employee->father_name_bn ?: ($employee->father_name ?: '—') }}</dd>
            </div>
            <div>
                <dt>৩. মাতার নাম:</dt>
                <dd>{{ $employee->mother_name_bn ?: ($employee->mother_name ?: '—') }}</dd>
            </div>
            <div>
                <dt>৪. স্বামী/স্ত্রীর নাম (প্রযোজ্য ক্ষেত্রে):</dt>
                <dd>{{ $employee->spouse_name_bn ?: ($employee->spouse_name ?: '—') }}</dd>
            </div>
            <div>
                <dt>৫. স্থায়ী ঠিকানা:</dt>
                <dd>{{ $employee->permanent_address_bn ?: ($employee->permanent_address ?: '—') }}</dd>
            </div>
            <div>
                <dt>৬. বর্তমান ঠিকানা:</dt>
                <dd>{{ $employee->present_address_bn ?: ($employee->present_address ?: '—') }}</dd>
            </div>
            <div>
                <dt>৭. জন্মতারিখ/বয়স:</dt>
                <dd>{{ $dobText }}</dd>
            </div>
            <div>
                <dt>৮. জাতীয় পরিচয়পত্র নম্বর (যদি থাকে):</dt>
                <dd>{{ $employee->nid_bn ?: ($employee->nid ? $en2bn($employee->nid) : '—') }}</dd>
            </div>
            <div>
                <dt>৯. শিক্ষাগত যোগ্যতা:</dt>
                <dd>{{ $eduStr }}</dd>
            </div>
            <div>
                <dt>১০. প্রশিক্ষণ (যদি থাকে):</dt>
                <dd>{{ $trainingStr }}</dd>
            </div>
            <div>
                <dt>১১. উচ্চতা (সে.মি.):</dt>
                <dd>{{ $heightStr }}</dd>
            </div>
            <div>
                <dt>১২. রক্তের গ্রুপ (যদি থাকে):</dt>
                <dd>{{ $bloodGroup }}</dd>
            </div>
            <div>
                <dt>১৩. বিশেষ সনাক্তকরণ চিহ্ন (যদি থাকে):</dt>
                <dd>{{ $health?->distinguish_mark_bn ?: ($health?->distinguish_mark ?: '—') }}</dd>
            </div>
            <div>
                <dt>১৪. সার্ভিস বই খোলার তারিখ:</dt>
                <dd>{{ $bookOpenDateText }}</dd>
            </div>
            <div>
                <dt>১৫. বাম হাতের বৃদ্ধাঙ্গুলির ছাপ:</dt>
                <dd>পাশের ঘরে</dd>
            </div>
        </dl>
        <div class="side">
            <div class="box box-photo" style="overflow:hidden;padding:0;">
                @if (!empty($employee->image_path))
                    <img src="{{ asset('public/' . $employee->image_path) }}"
                         onerror="this.onerror=null;this.src='{{ asset('resources/images/appimages/man.png') }}';"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    পাসপোর্ট সাইজ<br>ছবি
                @endif
            </div>
            <div class="box box-thumb">বাম বৃদ্ধাঙ্গুলি</div>
        </div>
    </div>
    <div class="p1-sign">
        <div class="p1-sign-grid">
            <div class="p1-sign-col">
                <div class="p1-sign-line"></div>
                <div class="p1-sign-label">শ্রমিকের স্বাক্ষর</div>
            </div>
            <div class="p1-sign-col">
                <div class="p1-sign-line"></div>
                <div class="p1-sign-label">মালিক/ব্যবস্থাপনা কর্তৃপক্ষের স্বাক্ষর</div>
            </div>
        </div>
        <div class="p1-sign-footer">
            <div>{{ $empName }}</div>
            <div>পৃষ্ঠা {{ $en2bn(1) }}</div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     PAGES 2–5: দ্বিতীয় অংশ — মালিক ও চাকরি (Fixed 4 pages)
═══════════════════════════════════════════════ --}}
@for ($p = 0; $p < $ownerPageCount; $p++)
@php
    $pgNum     = $ownerStart + $p;
    $partLabel = $en2bn($p + 1) . '/' . $en2bn($ownerPageCount);
@endphp
<section class="page" data-sb-section="owner" data-sb-page-index="{{ $p }}" data-sb-section-total="{{ $ownerPageCount }}">
    <div class="hd">
        <span>সার্ভিস বই · ফরম-৭</span>
        <span>বই নং: <span class="num">{{ $bookNo }}</span></span>
    </div>
    <h2>দ্বিতীয় অংশ: মালিক ও চাকরি ({{ $partLabel }})</h2>
    <div class="wide"><table>
        <colgroup>
            <col style="width:24%">
            <col style="width:18%">
            <col style="width:12%">
            <col style="width:12%">
            <col style="width:12%">
            <col style="width:11%">
            <col style="width:11%">
        </colgroup>
        <thead>
            <tr>
                <th class="c">প্রতিষ্ঠানের নাম ও ঠিকানা<small>(১)</small></th>
                <th class="c">মালিক/ব্যবস্থাপনা কর্তৃপক্ষের নাম<small>(২)</small></th>
                <th class="c">যোগদানের তারিখ<small>(৩)</small></th>
                <th class="c">চাকরি ত্যাগ/অবসানের তারিখ<small>(৪)</small></th>
                <th class="c">ত্যাগ/অবসানের ধরণ/কারণ<small>(৫)</small></th>
                <th class="c">মালিকের/ প্রাধিকার প্রাপ্ত ব্যক্তির স্বাক্ষর<small>(৬)</small></th>
                <th class="c">শ্রমিকের স্বাক্ষর/টিপসই<small>(৭)</small></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table></div>
    <div class="sign">
        <span>{{ $empName }}</span>
        <span>পৃষ্ঠা {{ $en2bn($pgNum) }}</span>
    </div>
</section>
@endfor


{{-- ═══════════════════════════════════════════════
     PAGES 6–9: তৃতীয় অংশ — চাকরির রেকর্ড, মজুরি ও ভাতা (Fixed 4 pages)
═══════════════════════════════════════════════ --}}
@for ($p = 0; $p < $wagesPageCount; $p++)
@php
    $pgNum     = $wagesStart + $p;
    $partLabel = $en2bn($p + 1) . '/' . $en2bn($wagesPageCount);
@endphp
<section class="page" data-sb-section="wages" data-sb-page-index="{{ $p }}" data-sb-section-total="{{ $wagesPageCount }}">
    <div class="hd">
        <span>সার্ভিস বই · ফরম-৭</span>
        <span>বই নং: <span class="num">{{ $bookNo }}</span></span>
    </div>
    <h2>তৃতীয় অংশ: চাকরির রেকর্ড, মজুরি ও ভাতা ({{ $partLabel }})</h2>
    <div class="wide"><table>
        <colgroup>
            <col style="width:11%">
            <col style="width:15%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7.5%">
            <col style="width:7%">
            <col style="width:7%">
        </colgroup>
        <thead>
            <tr>
                <th class="c" rowspan="2">বর্তমান পদে যোগদানের তারিখ<small>(১)</small></th>
                <th class="c" rowspan="2">পদবী ও কার্ড নং<small>(২)</small></th>
                <th class="c" colspan="4">মাসিক মজুরির হার <br>(টাকা)<small>(৩)</small></th>
                <th class="c" rowspan="2">অন্যান্য ভাতা<small>(৪)</small></th>
                <th class="c" rowspan="2">মোট প্রভিডেন্ড ফান্ড<small>(৫)</small></th>
                <th class="c" rowspan="2">শ্রমিকের প্রদেয় চাঁদা<small>(৬)</small></th>
                <th class="c" rowspan="2">মালিকের প্রদেয় চাঁদা<small>(৭)</small></th>
                <th class="c" rowspan="2">মালিকের/ প্রাধিকার প্রাপ্ত ব্যক্তির স্বাক্ষর<small>(৮)</small></th>
                <th class="c" rowspan="2">শ্রমিকের স্বাক্ষর/টিপসই<small>(৯)</small></th>
            </tr>
            <tr>
                <th class="c">মূল মজুরি</th>
                <th class="c">বাড়ি ভাড়া</th>
                <th class="c">চিকিৎসা</th>
                <th class="c">বোনাস (যদি থাকে)</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table></div>
    <div class="sign">
        <span>{{ $empName }}</span>
        <span>পৃষ্ঠা {{ $en2bn($pgNum) }}</span>
    </div>
</section>
@endfor


{{-- ═══════════════════════════════════════════════
     PAGES 10–13: চতুর্থ অংশ — ভোগকৃত ছুটির বিবরণ (Fixed 4 pages)
═══════════════════════════════════════════════ --}}
@for ($p = 0; $p < $leavePageCount; $p++)
@php
    $pgNum     = $leaveStart + $p;
    $partLabel = $en2bn($p + 1) . '/' . $en2bn($leavePageCount);
@endphp
<section class="page" data-sb-section="leave" data-sb-page-index="{{ $p }}" data-sb-section-total="{{ $leavePageCount }}">
    <div class="hd">
        <span>সার্ভিস বই · ফরম-৭</span>
        <span>বই নং: <span class="num">{{ $bookNo }}</span></span>
    </div>
    <h2>চতুর্থ অংশ: ভোগকৃত ছুটির বিবরণ ({{ $partLabel }})</h2>
    <div class="wide"><table>
        <colgroup>
            <col style="width:11%">
            <col style="width:11%">
            <col style="width:18%">
            <col style="width:10%">
            <col style="width:10%">
            <col style="width:10%">
            <col style="width:10%">
            <col style="width:10%">
            <col style="width:10%">
        </colgroup>
        <thead>
            <tr>
                <th class="c">হইতে<small>(১)</small></th>
                <th class="c">পর্যন্ত<small>(২)</small></th>
                <th class="c">মোট<small>(৩)</small></th>
                <th class="c">অভোগকৃত পাওনা<small>(৪)</small></th>
                <th class="c">নগদায়ন (দিন)<small>(৫)</small></th>
                <th class="c">নগদায়নের তারিখ<small>(৬)</small></th>
                <th class="c">অবশিষ্ট পাওনা<small>(৭)</small></th>
                <th class="c">মালিকের/ প্রাধিকার প্রাপ্ত ব্যক্তির স্বাক্ষর<small>(৮)</small></th>
                <th class="c">শ্রমিকের স্বাক্ষর/টিপসই<small>(৯)</small></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table></div>
    <div class="sign">
        <span>{{ $empName }}</span>
        <span>পৃষ্ঠা {{ $en2bn($pgNum) }}</span>
    </div>
</section>
@endfor


{{-- ═══════════════════════════════════════════════
     PAGES 14–16: পঞ্চম অংশ — শ্রমিকের আচরণের রেকর্ড (Fixed 3 pages)
═══════════════════════════════════════════════ --}}
@for ($p = 0; $p < $conductPageCount; $p++)
@php
    $pgNum     = $conductStart + $p;
    $partLabel = $en2bn($p + 1) . '/' . $en2bn($conductPageCount);
@endphp
<section class="page" data-sb-section="conduct" data-sb-page-index="{{ $p }}" data-sb-section-total="{{ $conductPageCount }}">
    <div class="hd">
        <span>সার্ভিস বই · ফরম-৭</span>
        <span>বই নং: <span class="num">{{ $bookNo }}</span></span>
    </div>
    <h2>পঞ্চম অংশ: শ্রমিকের আচরণের রেকর্ড ({{ $partLabel }})</h2>
    <div class="wide"><table>
        <colgroup>
            <col style="width:15%">
            <col style="width:51%">
            <col style="width:19%">
            <col style="width:15%">
        </colgroup>
        <thead>
            <tr>
                <th>তারিখ<small>(১)</small></th>
                <th>আচরণ সম্পর্কিত বিবরণ<small>(২)</small></th>
                <th class="c">মালিকের/ প্রাধিকার প্রাপ্ত ব্যক্তির স্বাক্ষর<small>(৩)</small></th>
                <th class="c">শ্রমিকের টিপসই<small>(৪)</small></th>
            </tr>
        </thead>
        <tbody></tbody>
    </table></div>
    @if ($p === 0)
    <p class="note">অসদাচরণের অভিযোগ প্রমাণিত না হওয়া পর্যন্ত লেখা যাবে না [বিধি ২১(২)]।</p>
    @endif
    <div class="sign">
        <span>{{ $empName }}</span>
        <span>পৃষ্ঠা {{ $en2bn($pgNum) }}</span>
    </div>
</section>
@endfor


{{-- ═══════════════════════════════════════════════
     INSIDE BACK COVER — এন্ট্রির নিয়ম
═══════════════════════════════════════════════ --}}
<section class="page">
    <h2 class="center" style="margin-top:30mm">পেছনের মলাটের ভেতর</h2>
    <h2>এন্ট্রির নিয়ম</h2>
    <ol class="rules">
        <li>চাকরি স্থায়ী হওয়ার ১ মাসের মধ্যে তথ্য লিখতে হবে।</li>
        <li>মজুরি বদল, বদলি, বিশেষ প্রশিক্ষণ, বার্ষিক ছুটি ভোগ বা নগদায়ন, চাকরির অবসান, জরিমানা বা পুরস্কার হলে ১৫ দিনের মধ্যে লিখতে হবে।</li>
        <li>অসদাচরণের অভিযোগ প্রমাণিত না হলে লেখা যাবে না।</li>
        <li>বই হারালে শ্রমিকের খরচে ডুপ্লিকেট দেওয়া হবে; তাতে "ডুপ্লিকেট" লেখা থাকবে।</li>
        <li>আগের মালিকের বই জমা নিলে ফরম-৭(ক) রসিদ দিতে হবে।</li>
    </ol>
</section>


{{-- ═══════════════════════════════════════════════
     BACK COVER
═══════════════════════════════════════════════ --}}
<section class="page cover">
    <p class="sub">পেছনের মলাট</p>
    <h2 style="font-size:1rem; color: #f3f6f3;">হারানো বই পাওয়া গেলে ফেরত দিন:</h2>
    <div class="meta">
        <p>{{ $compDisplay }}, মানবসম্পদ বিভাগ</p>
        <p>বই নং: <span class="num">{{ $bookNo }}</span></p>
    </div>
</section>


{{-- ═══════════════════════════════════════════════
     ROW TEMPLATES (DATA + BLANK PER SECTION)
═══════════════════════════════════════════════ --}}
<template id="tmpl-owner-row">
    <tr data-sb-row="data">
        <td class="sb-company"></td>
        <td class="sb-authority"></td>
        <td class="sb-join-date"></td>
        <td class="sb-end-date">-</td>
        <td class="sb-reason">-</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
    </tr>
</template>
<template id="tmpl-owner-blank">
    <tr data-sb-row="blank">
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
    </tr>
</template>

<template id="tmpl-wages-row">
    <tr data-sb-row="data">
        <td class="sb-effDate"></td>
        <td class="sb-desig"></td>
        <td class="c sb-basic"></td>
        <td class="c sb-house"></td>
        <td class="c sb-medical"></td>
        <td class="c sb-bonus">—</td>
        <td class="c sb-allowance"></td>
        <td class="c sb-pf-total"></td>
        <td class="c sb-deductions"></td>
        <td class="c sb-pf-employer"></td>
        <td class="c">&nbsp;</td>
        <td class="c">&nbsp;</td>
    </tr>
</template>
<template id="tmpl-wages-blank">
    <tr data-sb-row="blank">
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
    </tr>
</template>

<template id="tmpl-leave-row">
    <tr data-sb-row="data">
        <td class="sb-from-date"></td>
        <td class="sb-to-date"></td>
        <td class="c sb-total"></td>
        <td class="c sb-unavailed"></td>
        <td class="c sb-encash-days">—</td>
        <td class="c sb-encash-date">—</td>
        <td class="c sb-remaining"></td>
        <td class="c">&nbsp;</td>
        <td class="c">&nbsp;</td>
    </tr>
</template>
<template id="tmpl-leave-blank">
    <tr data-sb-row="blank">
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
    </tr>
</template>

<template id="tmpl-conduct-row">
    <tr data-sb-row="data">
        <td class="sb-date"></td>
        <td class="sb-note"></td>
        <td class="c sb-signed-by"></td>
        <td class="c">&nbsp;</td>
    </tr>
</template>
<template id="tmpl-conduct-blank">
    <tr data-sb-row="blank">
        <td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td>
    </tr>
</template>

<script>
(function () {
    var TARGET_BLANK_H = 28; // Target empty row height in px for A5
    var MIN_BLANK_H    = 22; // Minimum comfortable empty row height in px

    var SECTION_LABELS = {
        owner:   'দ্বিতীয় অংশ (মালিক ও চাকরি)',
        wages:   'তৃতীয় অংশ (চাকরির রেকর্ড, মজুরি ও ভাতা)',
        leave:   'চতুর্থ অংশ (ভোগকৃত ছুটির বিবরণ)',
        conduct: 'পঞ্চম অংশ (শ্রমিকের আচরণের রেকর্ড)'
    };

    function toBn(val) {
        var digits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
        return String(val).replace(/\d/g, function (d) { return digits[d]; });
    }

    function setCell(tr, selector, value) {
        var el = tr.querySelector(selector);
        if (el) {
            el.textContent = (value !== null && value !== undefined && value !== '') ? String(value) : '';
        }
    }

    function buildDataRow(sectionKey, item) {
        var tmpl = document.getElementById('tmpl-' + sectionKey + '-row');
        var frag = tmpl.content.cloneNode(true);
        var tr   = frag.querySelector('tr');

        if (sectionKey === 'owner') {
            setCell(tr, '.sb-company',   item.company);
            setCell(tr, '.sb-authority', item.authority);
            setCell(tr, '.sb-join-date', item.join_date);
            setCell(tr, '.sb-end-date',  item.end_date || '-');
            setCell(tr, '.sb-reason',    item.reason || '-');
        } else if (sectionKey === 'wages') {
            setCell(tr, '.sb-effDate',     item.effDate);
            setCell(tr, '.sb-desig',       item.desigAndCard);
            setCell(tr, '.sb-basic',       item.basicAmt);
            setCell(tr, '.sb-house',       item.houseAmt);
            setCell(tr, '.sb-medical',     item.medAmt);
            setCell(tr, '.sb-bonus',       item.bonus || '—');
            setCell(tr, '.sb-allowance',   item.allowAmt);
            setCell(tr, '.sb-pf-total',    item.totalPf);
            setCell(tr, '.sb-deductions',  item.allDeductions);
            setCell(tr, '.sb-pf-employer', item.employerPf);
        } else if (sectionKey === 'leave') {
            setCell(tr, '.sb-from-date',   item.from_date);
            setCell(tr, '.sb-to-date',     item.to_date);
            setCell(tr, '.sb-total',       item.total);
            setCell(tr, '.sb-unavailed',   item.unavailed);
            setCell(tr, '.sb-encash-days', item.encash_days || '—');
            setCell(tr, '.sb-encash-date', item.encash_date || '—');
            setCell(tr, '.sb-remaining',   item.remaining);
        } else if (sectionKey === 'conduct') {
            setCell(tr, '.sb-date',      item.date);
            setCell(tr, '.sb-note',      item.note);
            setCell(tr, '.sb-signed-by', item.signed_by);
        }

        return tr;
    }

    function fillEmptyRows(table, tbody, blankTmpl, maxTableH) {
        var usedTableH = table.offsetHeight;
        var remainingH = maxTableH - usedTableH;
        if (remainingH < MIN_BLANK_H) {
            return 0;
        }

        var blankCount = Math.max(1, Math.round(remainingH / TARGET_BLANK_H));
        while (blankCount > 1 && Math.floor(remainingH / blankCount) < MIN_BLANK_H) {
            blankCount--;
        }

        var baseH     = Math.floor(remainingH / blankCount);
        var remainder = remainingH - (baseH * blankCount);
        var addedRows = [];

        for (var b = 0; b < blankCount; b++) {
            var frag    = blankTmpl.content.cloneNode(true);
            var blankTr = frag.querySelector('tr');
            var h       = baseH + (b < remainder ? 1 : 0);
            blankTr.style.height = h + 'px';
            tbody.appendChild(blankTr);
            addedRows.push({ tr: blankTr, h: h });
        }

        // First try trimming 1px from individual blank rows if border rounding slightly exceeds maxTableH
        for (var i = addedRows.length - 1; i >= 0 && table.offsetHeight > maxTableH; i--) {
            while (addedRows[i].h > MIN_BLANK_H && table.offsetHeight > maxTableH) {
                addedRows[i].h -= 1;
                addedRows[i].tr.style.height = addedRows[i].h + 'px';
            }
        }

        // Fallback safety guard: drop trailing blank row(s) if table still exceeds maxTableH
        while (table.offsetHeight > maxTableH && addedRows.length > 0) {
            var last = addedRows.pop();
            if (last.tr.parentNode === tbody) {
                tbody.removeChild(last.tr);
            }
        }

        return addedRows.length;
    }

    function renderAllSections() {
        var dataEl = document.getElementById('sb-data');
        if (!dataEl) return;

        var data;
        try {
            data = JSON.parse(dataEl.textContent);
        } catch (e) {
            return;
        }

        var warnings = [];
        var breakdown = {};
        var maxPct = 0;
        var bottleneck = 'Owner';
        var SECTION_CAP_LABELS = {
            owner:   'Owner',
            wages:   'Wages',
            leave:   'Leave',
            conduct: 'Conduct'
        };

        ['owner', 'wages', 'leave', 'conduct'].forEach(function (secKey) {
            var items     = Array.isArray(data[secKey]) ? data[secKey] : [];
            var pages     = Array.prototype.slice.call(
                document.querySelectorAll('section.page[data-sb-section="' + secKey + '"]')
            );
            var blankTmpl = document.getElementById('tmpl-' + secKey + '-blank');
            if (!pages.length || !blankTmpl) return;

            var itemIdx            = 0;
            var totalDataFit       = 0;
            var lastUsedPageIdx    = -1;
            var lastPageBlankCount = 0;
            var sectionCapacityPx  = 0;
            var sectionUsedPx      = 0;

            pages.forEach(function (page, pIdx) {
                var wide  = page.querySelector('.wide');
                var table = wide ? wide.querySelector('table') : null;
                var tbody = table ? table.querySelector('tbody') : null;
                if (!wide || !table || !tbody) return;

                tbody.innerHTML = '';

                // Leave 2px safety margin so bottom border never clips or touches footer
                var maxTableH = Math.floor(wide.clientHeight - 14);
                if (maxTableH <= 0) return;

                var theadH = table.offsetHeight;
                sectionCapacityPx += Math.max(1, maxTableH - theadH);

                // 1. Place data rows at their natural ("necessary") content size
                while (itemIdx < items.length) {
                    var tr = buildDataRow(secKey, items[itemIdx]);
                    tbody.appendChild(tr);

                    if (table.offsetHeight > maxTableH) {
                        if (tbody.children.length === 1) {
                            // Single row alone is taller than available area; keep on this page
                            itemIdx++;
                            totalDataFit++;
                            lastUsedPageIdx = pIdx;
                        } else {
                            // Move this row to the next page of this section
                            tbody.removeChild(tr);
                        }
                        break;
                    }

                    itemIdx++;
                    totalDataFit++;
                    lastUsedPageIdx = pIdx;
                }

                sectionUsedPx += Math.max(0, table.offsetHeight - theadH);

                // 2. Fill remaining available space with empty rows
                var blanksAdded = fillEmptyRows(table, tbody, blankTmpl, maxTableH);
                if (pIdx === pages.length - 1) {
                    lastPageBlankCount = blanksAdded;
                }
            });

            var secPct = 0;
            if (itemIdx < items.length) {
                secPct = 100;
            } else if (sectionCapacityPx > 0) {
                secPct = Math.min(100, Math.round((sectionUsedPx / sectionCapacityPx) * 100));
            }
            breakdown[secKey] = secPct;
            if (secPct >= maxPct) {
                maxPct = secPct;
                bottleneck = SECTION_CAP_LABELS[secKey] || 'Owner';
            }

            // 3. Detect overflow or near-capacity on dedicated section pages
            var secLabel = SECTION_LABELS[secKey] || secKey;
            if (itemIdx < items.length) {
                var overflow = items.length - itemIdx;
                warnings.push({
                    type: 'overflow',
                    text: secLabel + ': মোট ' + toBn(items.length) + ' টি রেকর্ডের মধ্যে ' +
                          toBn(pages.length) + ' পৃষ্ঠায় ' + toBn(totalDataFit) +
                          ' টি ধরেছে (অতিরিক্ত ' + toBn(overflow) + ' টি রেকর্ড প্রদর্শন করা যায়নি)।'
                });
            } else if (items.length > 0 && lastUsedPageIdx === pages.length - 1 && lastPageBlankCount <= 2) {
                warnings.push({
                    type: 'near-limit',
                    text: secLabel + ': এই সেকশনের শেষ পৃষ্ঠায় পৌঁছেছে — ' +
                          toBn(pages.length) + ' পৃষ্ঠায় ' + toBn(totalDataFit) +
                          ' টি রেকর্ড বসেছে, মাত্র ' + toBn(lastPageBlankCount) + ' টি খালি সারি বাকি আছে।'
                });
            }
        });

        cacheMeasuredCapacity('a5', maxPct, bottleneck, breakdown);

        var warnBox  = document.getElementById('sb-overflow-warning');
        var warnList = document.getElementById('sb-overflow-msg');
        if (warnBox && warnList) {
            warnList.innerHTML = '';
            if (warnings.length > 0) {
                warnings.forEach(function (w) {
                    var li = document.createElement('li');
                    li.textContent = w.text;
                    warnList.appendChild(li);
                });
                warnBox.style.display = 'block';
            } else {
                warnBox.style.display = 'none';
            }
        }
    }

    var lastCachedPayload = null;
    function cacheMeasuredCapacity(format, capacityPct, capacitySection, breakdown) {
        var empId        = {{ (int) ($employee->id ?? 0) }};
        var bookId       = {{ (int) ($serviceBook->id ?? 0) }};
        var isActiveBook = {{ ($serviceBook && empty($serviceBook->closed_on)) ? 'true' : 'false' }};
        if (!empId || !bookId || !isActiveBook) return;

        var payloadObj = {
            emp_id: empId,
            book_id: bookId,
            format: format,
            capacity_pct: capacityPct,
            capacity_section: capacitySection,
            capacity_breakdown: {
                owner: breakdown.owner || 0,
                wages: breakdown.wages || 0,
                leave: breakdown.leave || 0,
                conduct: breakdown.conduct || 0
            }
        };
        var serialized = JSON.stringify(payloadObj);
        if (serialized === lastCachedPayload) return;
        lastCachedPayload = serialized;

        fetch("{{ route('pim.service-book.cache-capacity') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: serialized
        }).catch(function () {});
    }

    var lastW = 0;
    var lastH = 0;
    var renderedOnce = false;

    function tryRender(force) {
        var samplePage = document.querySelector('section.page[data-sb-section]');
        if (!samplePage) return false;

        var w = samplePage.clientWidth;
        var h = samplePage.clientHeight;
        // Wait while page is inside a hidden container (e.g. display:none iframe before onload)
        if (w <= 0 || h <= 0) return false;

        if (!force && renderedOnce && w === lastW && h === lastH) {
            return true;
        }

        lastW = w;
        lastH = h;
        renderedOnce = true;
        renderAllSections();
        return true;
    }

    function waitUntilVisible(attemptsLeft) {
        if (tryRender(false) || attemptsLeft <= 0) return;
        requestAnimationFrame(function () {
            waitUntilVisible(attemptsLeft - 1);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            if (!tryRender(false)) waitUntilVisible(240);
        });
    } else {
        if (!tryRender(false)) waitUntilVisible(240);
    }

    window.addEventListener('load', function () {
        tryRender(true);
    });

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(function () {
            tryRender(true);
        });
    }

    window.addEventListener('resize', function () {
        tryRender(true);
    });

    window.addEventListener('beforeprint', function () {
        tryRender(true);
    });

    if (typeof ResizeObserver !== 'undefined') {
        var observedPage = document.querySelector('section.page[data-sb-section]');
        if (observedPage) {
            var ro = new ResizeObserver(function () {
                tryRender(true);
            });
            ro.observe(observedPage);
        }
    }
})();
</script>

</body>
</html>
