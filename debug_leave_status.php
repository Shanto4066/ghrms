<?php

// Debug script to check leave and attendance data
// Run this in Laravel Tinker or as a standalone script

echo "=== DEBUG LEAVE STATUS UPDATE ===\n\n";

// Check attendance data for machine_id = 100467
echo "1. Checking attendance data for machine_id = 100467:\n";
$attendance = DB::table('t_att_status_log')
    ->where('machine_id', 100467)
    ->whereIn('att_date', ['2024-08-18', '2024-08-19'])
    ->get();

foreach ($attendance as $att) {
    echo "Date: {$att->att_date}, Status: {$att->status}, Emp MID: {$att->emp_mid}\n";
}

echo "\n2. Checking leave data for emp_mid = 403:\n";
$leaves = DB::table('leaves')
    ->where('emp_mid', 403)
    ->where('from_date', '<=', '2024-08-19')
    ->where('to_date', '>=', '2024-08-18')
    ->get();

foreach ($leaves as $leave) {
    echo "Leave ID: {$leave->id}, From: {$leave->from_date}, To: {$leave->to_date}, Status: {$leave->status}, Type ID: {$leave->leave_type_id}\n";
}

echo "\n3. Checking leave type for the leave:\n";
if ($leaves->count() > 0) {
    $leaveTypeId = $leaves->first()->leave_type_id;
    $leaveType = DB::table('leave_types')->where('id', $leaveTypeId)->first();
    if ($leaveType) {
        echo "Leave Type: {$leaveType->leave_name}\n";
    }
}

echo "\n4. Checking employee data for machine_id = 100467:\n";
$employee = DB::table('emps')->where('machine_id', 100467)->first();
if ($employee) {
    echo "Employee ID: {$employee->id}, Machine ID: {$employee->machine_id}, Status: {$employee->status}\n";
}

echo "\n5. Testing the leave query logic:\n";
$testDate = '2024-08-18';
$testEmpMid = 403;

$leaveCheck = DB::table('leaves as l')
    ->leftJoin('leave_types as lt', 'l.leave_type_id', '=', 'lt.id')
    ->select('l.status', 'lt.leave_name')
    ->where('l.emp_mid', $testEmpMid)
    ->where('l.from_date', '<=', $testDate)
    ->where('l.to_date', '>=', $testDate)
    ->whereIn('l.status', [1, 2, 3, 4, 7, 8])
    ->orderBy('l.created_at', 'desc')
    ->first();

if ($leaveCheck) {
    echo "Leave found for {$testDate}: Status = {$leaveCheck->status}, Type = {$leaveCheck->leave_name}\n";
} else {
    echo "No leave found for {$testDate}\n";
}

echo "\n=== END DEBUG ===\n";
