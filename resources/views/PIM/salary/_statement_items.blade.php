{{-- Item table for one company in the salary statement. Used on screen and in print. --}}
<table class="table stmt-items mb-0">
    <thead>
        <tr>
            <th>Payroll Type</th>
            <th>Payroll Item</th>
            <th>Amount Type</th>
            <th>Percentage / Flat</th>
            <th class="text-end num">Amount (BDT)</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($c->groups as $type => $items)
            @foreach ($items->values() as $k => $item)
                <tr>
                    @if ($k === 0)
                        <td rowspan="{{ $items->count() }}" class="type-cell">{{ $typeNames[$type] ?? 'Other' }}</td>
                    @endif
                    <td>{{ $item->item_name ?? '#' . $item->payroll_item_id }}</td>
                    <td>{{ $item->amount_type ?? '-' }}</td>
                    <td>{{ $item->policy }}</td>
                    <td class="text-end num">{{ $bdt($item->amount) }}</td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" class="text-end">Total Salary</td>
            <td class="text-end num">{{ $bdt($c->salary) }}</td>
        </tr>
        <tr>
            <td colspan="4" class="text-end">Total Allowance</td>
            <td class="text-end num">{{ $bdt($c->allowance) }}</td>
        </tr>
        <tr>
            <td colspan="4" class="text-end">Total Deduction</td>
            <td class="text-end num">({{ $bdt($c->deduction) }})</td>
        </tr>
        <tr class="net-row">
            <td colspan="4" class="text-end">Net Payable</td>
            <td class="text-end num">{{ $bdt($c->net) }}</td>
        </tr>
    </tfoot>
</table>
