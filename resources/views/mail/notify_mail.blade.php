<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
Dear <b>{{ $approver_name }}</b>,<br>
<br>
<span style="color: cornflowerblue">This is an automated notification from Galaxy My Portal.</span><br> 
<br> 
<b>{{ $applicant_name }}</b> [<b>{{ $applicant_code }}</b>], who holds the position of <b>{{ $designation }}</b> - <b>{{ $department }}</b>, <b>{{ $company }}</b> apply for a leave.<br>
<br>
Details of the leave application are as follows: <br>
- Leave Applied On: <b>{{ $created }}</b> <br>
- Leave type: <b>{{ $leave_type }}</b> <br>
- Leave Period: <b>{{ $sd }}</b> to <b>{{ $ed }}</b> <br>
- Leave Days Count: <b>{{ $days_count }}</b> day(s) <br>
<br>
During his leave,  <b>{{ $applicant_name }}</b> plans to stay at <b>{{ $location }}</b>, and the reason for the leave is <b>{{ $reson }}</b> .<br>
As the designated authority for <b>{{ $applicant_name }}</b> , your consent is required for the approval of this leave. Kindly take action in the Galaxy MyPortal leave approval panel at your earliest convenience.<br>
If you have any questions or require further information, please feel free to reach out <b>{{ $applicant_name }}</b><br>
<br>
Thank you for your prompt attention to this matter.<br>
<br>
Best regards,<br>
Galaxy My Portal
</body>
</html>