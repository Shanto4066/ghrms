<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Birthday Notification</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: Arial, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f4f4">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1); overflow:hidden;">
                    <tr>
                        <td align="center" bgcolor="#6e8efb" style="padding:20px 20px; color:#fff; font-size:24px; font-weight:bold;">
                            🎂 Birthday Notification 🎂
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 20px; text-align:left;">
                            <div style="color:#333333; font-size:16px; margin:20px 0;">
                                <p style="margin:0 0 10px 0;">Dear {{ $recipient->full_name }},</p>
                                <p style="margin:0;">We would like to inform you that today is the birthday of one of our valued team members.</p>
                            </div>
                            <div style="background-color:#f8f9fa; border-radius:5px; margin:20px 0; padding:15px;">
                                <p style="margin:6px 0; color:#333; font-size:16px;">
                                    <span style="font-weight:bold; display:inline-block; min-width:120px;">Name</span>
                                    <span> : {{ $birthday_person->full_name }}</span>
                                </p>
                                <p style="margin:6px 0; color:#333; font-size:16px;">
                                    <span style="font-weight:bold; display:inline-block; min-width:120px;">Designation</span>
                                    <span> : {{ $birthday_person->desig_name }}</span>
                                </p>
                                <p style="margin:6px 0; color:#333; font-size:16px;">
                                    <span style="font-weight:bold; display:inline-block; min-width:120px;">Department</span>
                                    <span> : {{ $birthday_person->depart_name }}</span>
                                </p>
                                <p style="margin:6px 0; color:#333; font-size:16px;">
                                    <span style="font-weight:bold; display:inline-block; min-width:120px;">Company</span>
                                    <span> : {{ $birthday_person->company }}</span>
                                </p>
                                <p style="margin:6px 0; color:#333; font-size:16px;">
                                    <span style="font-weight:bold; display:inline-block; min-width:120px;">Mobile</span>
                                    <span> : {{ $birthday_person->office_mobile }}</span>
                                </p>
                                <p style="margin:6px 0; color:#333; font-size:16px;">
                                    <span style="font-weight:bold; display:inline-block; min-width:120px;">Email</span>
                                    <span> : {{ $birthday_person->office_email }}</span>
                                </p>
                            </div>
                            <div style="color:#333333; font-size:16px; margin:20px 0;">
                                <p style="margin:0;">Let's make <strong>{{ $birthday_person->full_name }}'s</strong> day special by sending your warm wishes and greetings.</p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#f8f9fa" style="padding:20px; text-align:left; color:#666666; font-size:14px;">
                            Best regards,<br>
                            Human Resources Department<br>
                            Galaxy Group<br>
                            myportal.galaxybd.com [HRM ERP]
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
