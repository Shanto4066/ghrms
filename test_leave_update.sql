-- Test procedure to manually update leave status for specific records
DELIMITER $$

CREATE PROCEDURE test_leave_update()
BEGIN
    DECLARE leaveStatus INTEGER DEFAULT NULL;
    DECLARE leaveTypeName VARCHAR(50) DEFAULT NULL;
    DECLARE testDate DATE;
    DECLARE testEmpMid INTEGER DEFAULT 403;
    DECLARE testMachineId INTEGER DEFAULT 100469;

    -- Test for 2024-08-18
    SET testDate = '2024-08-18';

    -- Check if leave exists for this date
    SELECT l.status, lt.leave_name INTO leaveStatus, leaveTypeName
    FROM leaves l
    LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
    WHERE l.emp_mid = testEmpMid
    AND l.from_date <= testDate
    AND l.to_date >= testDate
    AND l.status IN (1, 2, 3, 4, 7, 8)
    ORDER BY l.created_at DESC
    LIMIT 1;

    -- Show what we found
    SELECT CONCAT('Date: ', testDate, ', Leave Status: ', IFNULL(leaveStatus, 'NULL'), ', Leave Type: ', IFNULL(leaveTypeName, 'NULL')) as result;

    -- Update if leave found
    IF leaveStatus IS NOT NULL AND leaveTypeName IS NOT NULL THEN
        UPDATE t_att_status_log
        SET status = leaveTypeName
        WHERE att_date = testDate
        AND machine_id = testMachineId;

        SELECT CONCAT('Updated status to: ', leaveTypeName, ' for date: ', testDate) as update_result;
    ELSE
        SELECT CONCAT('No leave found for date: ', testDate) as update_result;
    END IF;

    -- Test for 2024-08-19
    SET testDate = '2024-08-19';

    -- Check if leave exists for this date
    SELECT l.status, lt.leave_name INTO leaveStatus, leaveTypeName
    FROM leaves l
    LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
    WHERE l.emp_mid = testEmpMid
    AND l.from_date <= testDate
    AND l.to_date >= testDate
    AND l.status IN (1, 2, 3, 4, 7, 8)
    ORDER BY l.created_at DESC
    LIMIT 1;

    -- Show what we found
    SELECT CONCAT('Date: ', testDate, ', Leave Status: ', IFNULL(leaveStatus, 'NULL'), ', Leave Type: ', IFNULL(leaveTypeName, 'NULL')) as result;

    -- Update if leave found
    IF leaveStatus IS NOT NULL AND leaveTypeName IS NOT NULL THEN
        UPDATE t_att_status_log
        SET status = leaveTypeName
        WHERE att_date = testDate
        AND machine_id = testMachineId;

        SELECT CONCAT('Updated status to: ', leaveTypeName, ' for date: ', testDate) as update_result;
    ELSE
        SELECT CONCAT('No leave found for date: ', testDate) as update_result;
    END IF;

    -- Show final status
    SELECT '=== FINAL STATUS ===' as info;
    SELECT att_date, machine_id, status, emp_mid
    FROM t_att_status_log
    WHERE machine_id = testMachineId
    AND att_date IN ('2024-08-18', '2024-08-19');

END$$

DELIMITER ;

-- Call the test procedure
CALL test_leave_update();

-- Drop the test procedure
DROP PROCEDURE test_leave_update;
