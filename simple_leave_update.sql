-- Simple script to update attendance records with leave status
-- This will directly update existing "Absent" records to show leave status

-- First, let's see what needs to be updated
SELECT '=== CURRENT STATUS ===' as info;
SELECT id, att_date, machine_id, status, emp_mid
FROM t_att_status_log
WHERE id IN (453017, 452283);

-- Now update the records with leave status
UPDATE t_att_status_log tasl
JOIN (
    SELECT l.emp_mid, lt.leave_name
    FROM leaves l
    LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
    WHERE l.emp_mid = 403
    AND l.from_date <= '2025-08-18'
    AND l.to_date >= '2025-08-18'
    AND l.status IN (1, 2, 3, 4, 7, 8)
    ORDER BY l.created_at DESC
    LIMIT 1
) leave_info ON tasl.emp_mid = leave_info.emp_mid
SET tasl.status = leave_info.leave_name
WHERE tasl.att_date = '2025-08-18'
AND tasl.machine_id = 100469
AND tasl.status = 'Absent';

-- Check the result
SELECT '=== AFTER UPDATE ===' as info;
SELECT id, att_date, machine_id, status, emp_mid
FROM t_att_status_log
WHERE id IN (453017, 452283);
