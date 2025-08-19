DELIMITER $$

CREATE PROCEDURE insert_att_log(IN x INT)
BEGIN

	DECLARE finished INTEGER DEFAULT 0;
	DECLARE pAtt_date date;
	DECLARE pMachine_id INTEGER;
	DECLARE pIntime time;
	DECLARE pOuttime time;
	DECLARE pWorkingHour time;
	DECLARE pStatus varchar(15);
	DECLARE pEmp_mid INTEGER;
	DECLARE pSRC varchar(15);
	DECLARE pShiift_id INTEGER;

	DECLARE insertFound INTEGER;
	DECLARE oldStatus varchar(15);

	DECLARE off_worked INTEGER;
	DECLARE off_intime time;
	DECLARE off_outtime time;
	DECLARE off_wh time;

	DECLARE dummyValue varchar(15);

	-- New variables for leave handling
	DECLARE leaveStatus INTEGER DEFAULT NULL;
	DECLARE leaveStatusText varchar(50) DEFAULT NULL;
	DECLARE leaveTypeName varchar(50) DEFAULT NULL;

	-- Cursor for existing attendance records
	DECLARE C1 CURSOR FOR SELECT
		tasl.att_date,
		tasl.machine_id,
		tasl.intime,
		tasl.outtime,
		tasl.working_hour,
		tasl.status,
		tasl.emp_mid,
		tasl.src,
		tasl.shift_id
	FROM t_att_status_log tasl
	WHERE tasl.att_date = pAtt_date;

	-- Handler for cursor
	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	-- Set the target date
	SET pAtt_date = DATE(now() - INTERVAL x DAY);

	OPEN C1;

	C1_LOOP: LOOP
		FETCH C1 INTO pAtt_date,pMachine_id,pIntime,pOuttime,pWorkingHour,pStatus,pEmp_mid,pSRC,pShiift_id;
		IF finished = 1 THEN
			LEAVE C1_LOOP;
		END IF;

		-- Check if employee has applied leave for this date and get leave type name
		SELECT l.status, lt.leave_name INTO leaveStatus, leaveTypeName
		FROM leaves l
		LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
		WHERE l.emp_mid = pEmp_mid
		AND l.from_date <= pAtt_date
		AND l.to_date >= pAtt_date
		AND l.status IN (1, 2, 3, 4, 7, 8) -- Applied, Request For Revised, Recommended, Approved, acknowledgment, Revised
		ORDER BY l.created_at DESC
		LIMIT 1;

		-- Set leave status text to the actual leave type name
		IF leaveStatus IS NOT NULL AND leaveTypeName IS NOT NULL THEN
			SET leaveStatusText = leaveTypeName;
		ELSEIF leaveStatus IS NOT NULL THEN
			SET leaveStatusText = 'Leave';
		END IF;

		-- If leave is found, update the existing attendance record
		IF leaveStatusText IS NOT NULL THEN
			UPDATE t_att_status_log
			SET status = leaveStatusText
			WHERE att_date = pAtt_date AND machine_id = pMachine_id;
		END IF;

	END LOOP C1_LOOP;
	CLOSE C1;

	-- Now process new records for employees who don't have attendance records yet
	-- We'll use a simple INSERT with SELECT approach instead of cursor

	INSERT INTO t_att_status_log(att_date,machine_id,intime,outtime,working_hour,status,emp_mid,src,shift_id)
	SELECT
		pAtt_date as att_date,
		e.machine_id,
		ta.intime,
		ta.outtime,
		TIMEDIFF(TIME_FORMAT(ta.outtime, '%H:%i'),TIME_FORMAT(ta.intime, '%H:%i')) as working_hour,
		CASE
			WHEN l.status IS NOT NULL AND lt.leave_name IS NOT NULL THEN lt.leave_name
			WHEN l.status IS NOT NULL THEN 'Leave'
			ELSE get_att_status(pAtt_date,ta.intime,as2.in_time_grace_period,e.company_type ,e.company_id,e.id )
		END as status,
		e.id as emp_mid,
		ta.src,
		e.shift_id
	FROM add_shifts as2,emps e
	LEFT JOIN t_att_inout ta ON e.machine_id = ta.machine_id AND ta.att_date = pAtt_date
	LEFT JOIN leaves l ON l.emp_mid = e.id
		AND l.from_date <= pAtt_date
		AND l.to_date >= pAtt_date
		AND l.status IN (1, 2, 3, 4, 7, 8)
	LEFT JOIN leave_types lt ON l.leave_type_id = lt.id
	WHERE e.shift_id = as2.id
	AND e.status = 'Active'
	AND NOT EXISTS (
		SELECT 1 FROM t_att_status_log tasl2
		WHERE tasl2.att_date = pAtt_date AND tasl2.machine_id = e.machine_id
	);

END$$

DELIMITER ;
