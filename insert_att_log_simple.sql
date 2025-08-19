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

	-- Process the specific date (x days ago)
	DEClARE C1 CURSOR FOR SELECT
		DATE(now() - INTERVAL x DAY) as att_date,
		e.machine_id,
		ta.intime,
		ta.outtime,
		TIMEDIFF(TIME_FORMAT(ta.outtime, '%H:%i'),TIME_FORMAT(ta.intime, '%H:%i')) wh,
		get_att_status(DATE(now() - INTERVAL x DAY),ta.intime,as2.in_time_grace_period,e.company_type ,e.company_id,e.id ) status,
		e.id emp_mid,
		ta.src,
		e.shift_id
	from add_shifts as2,emps e
	left join t_att_inout ta on e.machine_id =ta.machine_id and ta.att_date =DATE(now() - INTERVAL x DAY)
	where e.shift_id =as2.id and e.status ='Active';

	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	OPEN C1;

	C1_LOOP: LOOP
		FETCH C1 INTO pAtt_date,pMachine_id,pIntime,pOuttime,pWorkingHour,pStatus,pEmp_mid,pSRC,pShiift_id;
		IF finished = 1 THEN
			LEAVE C1_LOOP;
		END IF;

		select count(id),status into insertFound,oldStatus from t_att_status_log tasl where att_date =pAtt_date and machine_id = pMachine_id;

		select count(id),io.intime,io.outtime,TIMEDIFF(TIME_FORMAT(io.outtime, '%H:%i'),TIME_FORMAT(io.intime, '%H:%i'))
		into off_worked,off_intime,off_outtime,off_wh from t_att_inout io where att_date =pAtt_date and machine_id = pMachine_id;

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

-- 			record not found so insert
			if insertFound=0 then
				if off_worked=0 then
					-- If leave is applied, use leave status instead of regular status
					IF leaveStatusText IS NOT NULL THEN
						INSERT INTO t_att_status_log(att_date,machine_id,intime,outtime,working_hour,status,emp_mid,src,shift_id)
						values (pAtt_date,pMachine_id,pIntime,pOuttime,pWorkingHour,leaveStatusText,pEmp_mid,pSRC,pShiift_id);
					ELSE
						INSERT INTO t_att_status_log(att_date,machine_id,intime,outtime,working_hour,status,emp_mid,src,shift_id)
						values (pAtt_date,pMachine_id,pIntime,pOuttime,pWorkingHour,pStatus,pEmp_mid,pSRC,pShiift_id);
					END IF;
				else
					-- If leave is applied, use leave status instead of regular status
					IF leaveStatusText IS NOT NULL THEN
						INSERT INTO t_att_status_log(att_date,machine_id,intime,outtime,working_hour,status,emp_mid,src,shift_id)
						values (pAtt_date,pMachine_id,off_intime,off_outtime,off_wh,leaveStatusText,pEmp_mid,pSRC,pShiift_id);
					ELSE
						INSERT INTO t_att_status_log(att_date,machine_id,intime,outtime,working_hour,status,emp_mid,src,shift_id)
						values (pAtt_date,pMachine_id,off_intime,off_outtime,off_wh,pStatus,pEmp_mid,pSRC,pShiift_id);
					END IF;
				end if;
-- 			record not found so insert

-- 			record found
			else
				-- Handle leave status updates - PRIORITY: Leave status overrides all other statuses
				IF leaveStatusText IS NOT NULL THEN
					-- If leave status exists, update with leave status regardless of current status
					IF off_worked=0 then
						update t_att_status_log set status=leaveStatusText where att_date =pAtt_date and machine_id = pMachine_id;
					ELSE
						update t_att_status_log set status=leaveStatusText,intime=off_intime,outtime=off_outtime,working_hour=off_wh where att_date =pAtt_date and machine_id = pMachine_id;
					END IF;
				ELSE
					-- Original logic for non-leave statuses (only when no leave is applied)
					if oldStatus ='Holiday' and off_worked=0 then
						update t_att_status_log set status='Holiday' where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Holiday' and off_worked>0 then
						update t_att_status_log set status='Holiday',intime=off_intime,outtime=off_outtime,working_hour=off_wh where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Weekend' and off_worked=0 then
						update t_att_status_log set status='Weekend' where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Weekend' and off_worked>0 then
						update t_att_status_log set status='Weekend',intime=off_intime,outtime=off_outtime,working_hour=off_wh where att_date =pAtt_date and machine_id = pMachine_id;
					elseif pStatus='Present' then
						update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
					elseif pStatus='Late' and oldStatus in ('Late Applied','Late Approved') then
						update t_att_status_log set outtime=pOuttime,working_hour=pWorkingHour where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Weekend' and pStatus in ('Late','Present','Absent') then
						update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Holiday' and pStatus in ('Late','Present','Absent') then
						update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
					elseif pStatus=oldStatus then
						update t_att_status_log set outtime=pOuttime,working_hour=pWorkingHour where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Duty Travel' then
						update t_att_status_log set outtime=pOuttime where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='In Lieu' then
						update t_att_status_log set outtime=pOuttime where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Absent' and pStatus ='Duty Travel' then
						update t_att_status_log set status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Absent' and pStatus ='In Lieu' then
						update t_att_status_log set status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Absent' and pStatus in ('Late','Present','Leave') then
						update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
					elseif oldStatus ='Processing..' and pStatus in ('Late','Present','Absent','Leave') then
						update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=pStatus
						where att_date =pAtt_date and machine_id = pMachine_id;
					else
						update t_att_status_log set status='Processing..' where att_date =pAtt_date and machine_id = pMachine_id;
					end if;
				END IF;
			end if;
-- 			record found
	END LOOP C1_LOOP;
	CLOSE C1;
END$$

DELIMITER ;
