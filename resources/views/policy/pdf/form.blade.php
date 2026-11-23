<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $policy->title }}</title>
    <style>
        @page { margin: 34px 38px 30px 38px; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9.6pt; color: #1a1a1a; line-height: 1.28; }
        table { width: 100%; border-collapse: collapse; }
        td, th { border: 0.8px solid #8c8c8c; padding: 3px 6px; vertical-align: middle; }
        p { margin: 0; }
        strong, b { font-weight: bold; }

        .page { page-break-after: always; }
        .page:last-child { page-break-after: auto; }

        .head td { border: 0; padding: 0; }
        .head { border: 0.8px solid #8c8c8c; margin-bottom: 14px; }
        .head .logo { width: 150px; padding: 6px 8px; }
        .head .logo img { width: 125px; }
        .head .org { text-align: center; padding: 8px 0 6px; }
        .head .org .name { font-size: 15pt; font-weight: bold; }
        .head .org .dept { font-size: 9.6pt; margin-top: 2px; }
        .head .org .ver { font-size: 8.4pt; color: #595959; margin-top: 10px; }
        .head .copy { width: 150px; text-align: right; vertical-align: bottom; padding: 0 8px 7px 0; color: #000; font-weight: bold; font-size: 8.6pt; letter-spacing: .4px; }

        /* Printer-friendly: light gray headers only, black text, thin rules. */
        .bar { background: #f2f2f2; color: #000; font-weight: bold; text-transform: uppercase; font-size: 9.4pt; letter-spacing: .3px;
               padding: 3px 6px; border: 0.8px solid #8c8c8c; }
        .box { margin-bottom: 14px; }
        .intro { border: 0.8px solid #8c8c8c; border-top: 0; padding: 3px 6px; }

        .rules th { background: #f2f2f2; text-align: left; font-weight: bold; }
        .rules .no { width: 40px; text-align: center; }

        .label { background: none; font-weight: bold; }
        .details td { height: 17px; }
        .details .label { width: 18%; }
        .ack-text { font-weight: bold; border: 0.8px solid #8c8c8c; border-top: 0; padding: 4px 6px; }
        .sign .label { width: 22%; }
        .sign .tall { height: 30px; }
        .sign .short { height: 19px; }
        .nb tr:first-child td { border-top: 0; }
        .accepted { font-weight: bold; letter-spacing: .3px; }
        .tick { font-family: 'DejaVu Sans', sans-serif; }
        .muted { color: #404040; font-size: 8.6pt; }
        .note { font-style: italic; font-size: 7.8pt; margin-top: 3px; }
    </style>
</head>
<body>
@php
    $rules  = $policy->ruleItems();
    $copies = [
        ['label' => 'STAFF COPY', 'note' => $policy->staff_copy_note_text],
        ['label' => mb_strtoupper($policy->office_copy_label), 'note' => $policy->office_copy_note_text],
    ];
@endphp

@foreach ($copies as $copy)
<div class="page">
    <table class="head">
        <tr>
            <td class="logo">@if ($logo)<img src="{{ $logo }}" alt="">@endif</td>
            <td class="org">
                <div class="name">{{ $policy->org_name }}</div>
                <div class="dept">{{ $policy->issuing_department }}</div>
                <div class="ver">{!! str_replace('|', '&nbsp;&nbsp;|&nbsp;&nbsp;', e(preg_replace('/\s+\|\s+/', '|', $policy->version_label))) !!}</div>
            </td>
            <td class="copy">{{ $copy['label'] }}</td>
        </tr>
    </table>

    <div class="box">
        <div class="bar">{{ $policy->title }}</div>
        @if ($policy->intro)
            <div class="intro">{!! $policy->intro !!}</div>
        @endif
    </div>

    @if (count($rules))
        <table class="rules box">
            <tr>
                <th class="no">No.</th>
                <th>{{ $policy->rules_heading }}</th>
            </tr>
            @foreach ($rules as $i => $rule)
                <tr>
                    <td class="no">{{ $i + 1 }}</td>
                    <td>{!! $rule !!}</td>
                </tr>
            @endforeach
        </table>
    @endif

    <div class="box">
        <div class="bar">Employee Details</div>
        <table class="details nb">
            <tr>
                <td class="label">Employee Name</td><td style="width:32%">{{ $employee['name'] ?? '' }}</td>
                <td class="label">Employee ID</td><td>{{ $employee['code'] ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Department</td><td>{{ $employee['department'] ?? '' }}</td>
                <td class="label">Designation</td><td>{{ $employee['designation'] ?? '' }}</td>
            </tr>
            <tr>
                <td class="label">Email Address</td><td>{{ $employee['email'] ?? '' }}</td>
                <td class="label">Date of Joining</td><td>{{ $employee['doj'] ?? '' }}</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <div class="bar">Acknowledgment</div>
        <div class="ack-text">{{ $policy->ack_text_rendered }}</div>
        <table class="sign nb">
            @if (!empty($ack))
                <tr>
                    <td class="label tall">Signature</td>
                    <td>
                        @if ($ack->method === 'Manual')
                            <span class="accepted"><span class="tick">&#10003;</span> ACCEPTED (RECORDED BY ADMIN)</span>
                        @else
                            <span class="accepted"><span class="tick">&#10003;</span> ACCEPTED ELECTRONICALLY</span>
                            <span class="muted">&nbsp;on Galaxy My Portal by {{ $employee['name'] ?? '' }}</span>
                        @endif
                    </td>
                </tr>
                <tr><td class="label short">Date</td><td>{{ $ack->acknowledged_at->format('d-M-Y h:i A') }}</td></tr>
                <tr>
                    <td class="label short">Record</td>
                    <td class="muted">
                        @if ($ack->method === 'Manual')
                            Accepted manually by admin{{ $ack->acknowledgedBy ? ': ' . $ack->acknowledgedBy->name : '' }}{{ $ack->remarks ? ' · Remarks: ' . $ack->remarks : '' }}
                        @else
                            Accepted by the employee (tick box + Accept){{ $ack->ip_address ? ' · IP ' . $ack->ip_address : '' }}
                        @endif
                        · Ref #{{ $ack->id }}
                    </td>
                </tr>
            @else
                <tr><td class="label tall">Signature</td><td></td></tr>
                <tr><td class="label short">Date</td><td></td></tr>
            @endif
        </table>
    </div>

    <div>
        <div class="bar">{{ $policy->authorizer_heading }}</div>
        <table class="sign nb">
            <tr><td class="label short">{{ $policy->authorizer_label }}</td><td></td></tr>
            <tr><td class="label tall">Signature</td><td></td></tr>
            <tr><td class="label short">Date</td><td></td></tr>
        </table>
        <div class="note">{{ $copy['note'] }}</div>
    </div>
</div>
@endforeach
</body>
</html>
