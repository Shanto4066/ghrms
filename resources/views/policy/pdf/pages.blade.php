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
            <td class="side"></td>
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
