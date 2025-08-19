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
	DECLARE inout_found INTEGER;

	DECLARE dummyValue varchar(15);

	DEClARE C1 CURSOR FOR SELECT ifnull(ta.att_date,DATE(now() - INTERVAL x DAY)) att_date,e.machine_id,ta.intime ,ta.outtime,TIMEDIFF(TIME_FORMAT(ta.outtime, '%H:%i'),TIME_FORMAT(ta.intime, '%H:%i')) wh,
	get_att_status(ifnull(ta.att_date,DATE(now() - INTERVAL x DAY)),ta.intime,as2.in_time_grace_period,e.company_type ,e.company_id,e.id ) status ,e.id emp_mid,
	ta.src,e.shift_id
	from add_shifts as2,emps e left join t_att_inout ta on e.machine_id =ta.machine_id and ta.att_date =DATE(now() - INTERVAL x DAY) where e.shift_id =as2.id and e.status ='Active';

	DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

	OPEN C1;

	C1_LOOP: LOOP
		FETCH C1 INTO pAtt_date,pMachine_id,pIntime,pOuttime,pWorkingHour,pStatus,pEmp_mid,pSRC,pShiift_id;
		IF finished = 1 THEN
			LEAVE C1_LOOP;
		END IF;


		select count(id),status into insertFound,oldStatus from t_att_status_log tasl where att_date =pAtt_date and machine_id = pMachine_id;


-- 			record not found so insert
			if insertFound=0 then
				INSERT INTO t_att_status_log(att_date,machine_id,intime,outtime,working_hour,status,emp_mid,src,shift_id) values (pAtt_date,pMachine_id,pIntime,pOuttime,pWorkingHour,pStatus,pEmp_mid,pSRC,pShiift_id);
-- 			record not found so insert

-- 			record found
			else

				if pStatus='Holiday' then
					update t_att_status_log set status='Holiday' where att_date =pAtt_date and machine_id = pMachine_id;
				elseif pStatus='Weekend' then
					update t_att_status_log set status='Weekend' where att_date =pAtt_date and machine_id = pMachine_id;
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
				elseif oldStatus ='Absent' and leaveStatusText in ('Leave','Annual Leave','Casual Leave','Sick Leave','Maternity Leave','Paternity Leave') then
					update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=leaveStatusText where att_date =pAtt_date and machine_id = pMachine_id;
                elseif oldStatus ='Processing..' and pStatus in ('Late','Present','Absent','Leave') then
					update t_att_status_log set intime=pIntime,outtime=pOuttime,working_hour=pWorkingHour,src=pSRC,status=pStatus where att_date =pAtt_date and machine_id = pMachine_id;
				else
					update t_att_status_log set status='Processing..' where att_date =pAtt_date and machine_id = pMachine_id;
				end if;
			end if;
-- 			record found
	END LOOP C1_LOOP;
	CLOSE C1;
end;
