-- Debug SQL script to check leave and attendance data
-- Run this directly in MySQL

-- 1. Check attendance data for machine_id = 100469
SELECT '=== ATTENDANCE DATA ===' as info;
SELECT att_date, machine_id, status, emp_mid
FROM t_att_status_log
WHERE machine_id = 100469
AND att_date IN ('2024-08-18', '2024-08-19');

-- 2. Check leave data for emp_mid = 403
SELECT '=== LEAVE DATA ===' as info;
SELECT id, emp_mid, from_date, to_date, status, leave_type_id, created_at
FROM leaves
WHERE emp_mid = 403
AND from_date <= '2024-08-19'
AND to_date >= '2024-08-18';

-- 3. Check leave type
SELECT '=== LEAVE TYPE ===' as info;
SELECT lt.id, lt.leave_name
FROM leaves l
LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
WHERE l.emp_mid = 403
AND l.from_date <= '2024-08-19'
AND l.to_date >= '2024-08-18';

-- 4. Check employee data
SELECT '=== EMPLOYEE DATA ===' as info;
SELECT id, machine_id, status
FROM emps
WHERE machine_id = 100469;

-- 5. Test the exact leave query from the procedure
SELECT '=== LEAVE QUERY TEST ===' as info;
SELECT l.status, lt.leave_name
FROM leaves l
LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
WHERE l.emp_mid = 403
AND l.from_date <= '2024-08-18'
AND l.to_date >= '2024-08-18'
AND l.status IN (1, 2, 3, 4, 7, 8)
ORDER BY l.created_at DESC
LIMIT 1;

-- 6. Test for both dates
SELECT '=== LEAVE QUERY TEST FOR 2024-08-19 ===' as info;
SELECT l.status, lt.leave_name
FROM leaves l
LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
WHERE l.emp_mid = 403
AND l.from_date <= '2024-08-19'
AND l.to_date >= '2024-08-19'
AND l.status IN (1, 2, 3, 4, 7, 8)
ORDER BY l.created_at DESC
LIMIT 1;
