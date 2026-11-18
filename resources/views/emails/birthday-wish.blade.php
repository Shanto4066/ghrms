<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday!</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f4f4">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="border-radius:0; box-shadow:none;">
                    <tr>
                        <td align="center" bgcolor="#6e8efb" style="padding:20px; color:#fff; font-size:32px; font-family:Arial,sans-serif;">
                            🎉 Happy Birthday! 🎉
                        </td>
                    </tr>
                    <tr>
                        <td align="center">
                            <img src="{{ asset('/public/' . $employee->image_path) ? asset('/public/' . $employee->image_path) : 'http://myportal.galaxybd.com/resources/images/appimages/cake.png' }}" width="100" height="100" alt="Birthday Cake" style="display:block; margin-top: 35px!important; margin:0 auto; border-radius:50%; border:3px solid #6e8efb;">
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:20px; font-family:Arial,sans-serif; color:#333; font-size:22px; font-weight:bold;">
                            Dear {{ $employee->full_name }} <br>
                            <small style="font-family:Arial,sans-serif; color:#9b9797; font-size:13px;">{{ $employee->desig_name }} | {{ $employee->depart_name }} | {{ $employee->company }}</small>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 20px 20px 20px; font-family:Arial,sans-serif; color:#333; font-size:16px;">
                            On behalf of the entire Galaxy group family, we wish you a very Happy Birthday!
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:0 20px 20px 20px; font-family:Arial,sans-serif; color:#333; font-size:16px;">
                            May this special day bring you joy, success, and good health. We hope the year ahead is filled with great achievements and happy moments in both your personal and professional life.<br><br>

                        </td>
                    </tr>
                    <tr>
                        <td align="left" bgcolor="#f8f9fa" style="padding:20px; font-family:Arial,sans-serif; color:#666; font-size:14px;">
                            Warm wishes,<br>
                            Human Resources Department<br>
                            Galaxy Bangladesh<br>
                            myportal.galaxybd.com [HRM ERP]
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
