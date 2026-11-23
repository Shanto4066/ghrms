{{--
    Screen version of the advisory in its original layout.
    Expects: $policy; optional $employee (array from employeeDetails), $copyLabel.
--}}
@php
    $logoUrl = asset('resources/images/appimages/galaxy_policy_logo.png');
    $rules   = $policy->ruleItems();
@endphp

<div class="pdoc-head">
    <div><img src="{{ $logoUrl }}" alt="Galaxy"></div>
    <div class="pdoc-org">
        <h3>{{ $policy->org_name }}</h3>
        <div class="pdoc-dept">{{ $policy->issuing_department }}</div>
        <div class="pdoc-ver">{{ $policy->version_label }}</div>
    </div>
    <div class="pdoc-copy">{{ $copyLabel ?? '' }}</div>
</div>

<div class="pdoc-box">
    <div class="pdoc-bar">{{ $policy->title }}</div>
    @if ($policy->intro)
        <div class="pdoc-intro">{!! $policy->intro !!}</div>
    @endif
</div>

@if (count($rules))
    <table class="pdoc-rules" style="margin-bottom:18px">
        <thead>
            <tr>
                <th>No.</th>
                <th>{{ $policy->rules_heading }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rules as $i => $rule)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{!! $rule !!}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@if (!empty($employee) || !empty($showBlankDetails))
    <div class="pdoc-box">
        <div class="pdoc-bar">Employee Details</div>
        <table class="pdoc-details">
            <tr>
                <td class="pdoc-label">Employee Name</td><td>{{ $employee['name'] ?? '' }}</td>
                <td class="pdoc-label">Employee ID</td><td>{{ $employee['code'] ?? '' }}</td>
            </tr>
            <tr>
                <td class="pdoc-label">Department</td><td>{{ $employee['department'] ?? '' }}</td>
                <td class="pdoc-label">Designation</td><td>{{ $employee['designation'] ?? '' }}</td>
            </tr>
            <tr>
                <td class="pdoc-label">Email Address</td><td style="word-break:break-all">{{ $employee['email'] ?? '' }}</td>
                <td class="pdoc-label">Date of Joining</td><td>{{ $employee['doj'] ?? '' }}</td>
            </tr>
        </table>
    </div>
@endif
