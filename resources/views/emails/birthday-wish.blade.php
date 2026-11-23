@php
    // image_path may or may not already start with "public/" — normalise so the URL never doubles it.
    $photoPath = preg_replace('#^/?public/#', '', ltrim((string) ($employee->image_path ?? ''), '/'));
    $photoUrl = $photoPath !== ''
        ? asset('/public/' . $photoPath)
        : 'http://myportal.galaxybd.com/resources/images/appimages/man.png';
    $firstName = trim(explode(' ', trim($employee->full_name ?? ''))[0] ?? '') ?: 'Colleague';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="x-apple-disable-message-reformatting">
<meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
<title>Happy Birthday - Galaxy Bangladesh</title>
<!-- Web font: Poppins. Apple Mail, iOS and most Android clients load it; others fall back to Arial. -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" type="text/css">
<style type="text/css">
  body, table, td, p, a, h1, h2 { font-family:'Poppins', Arial, Helvetica, sans-serif; }
  a { text-decoration:none; }
  @@media only screen and (max-width:620px) {
    .card { width:100% !important; max-width:100% !important; }
    .pad { padding-left:22px !important; padding-right:22px !important; }
    .h1 { font-size:34px !important; line-height:38px !important; }
  }
</style>
</head>
<body style="margin:0; padding:0; background-color:#eef2f8; font-family:'Poppins', Arial, Helvetica, sans-serif; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">

<!-- Preheader -->
<div style="display:none; font-size:1px; line-height:1px; max-height:0; max-width:0; opacity:0; overflow:hidden; mso-hide:all;">
  A very Happy Birthday to you, from everyone at Galaxy Bangladesh.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#eef2f8" style="background-color:#eef2f8;">
<tr>
<td align="center" style="padding:28px 12px;">

  <!-- Card -->
  <table role="presentation" class="card" width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="width:600px; max-width:600px; background-color:#ffffff; border-radius:24px;">

    <!-- Tri-colour top stripe -->
    <tr>
      <td style="padding:0; border-radius:24px 24px 0 0;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
          <tr>
            <td width="50%" height="6" bgcolor="#0b3d91" style="background-color:#0b3d91; height:6px; font-size:0; line-height:0;">&nbsp;</td>
            <td width="25%" height="6" bgcolor="#1f8a70" style="background-color:#1f8a70; height:6px; font-size:0; line-height:0;">&nbsp;</td>
            <td width="25%" height="6" bgcolor="#ffd166" style="background-color:#ffd166; height:6px; font-size:0; line-height:0;">&nbsp;</td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Header -->
    <tr>
      <td align="center" class="pad" bgcolor="#0b3d91" style="background-color:#0b3d91; padding:42px 28px 40px 28px;">
        <p style="margin:0; color:#ffd166; font-family:'Poppins', Arial, sans-serif; font-size:11px; font-weight:600; letter-spacing:5px; text-transform:uppercase;">Galaxy Bangladesh</p>
        <h1 class="h1" style="margin:14px 0 0 0; color:#ffffff; font-family:'Poppins', Arial, sans-serif; font-size:44px; line-height:48px; font-weight:800; letter-spacing:-0.5px;">Happy Birthday</h1>
        <p style="margin:14px 0 0 0; color:#c9d7f2; font-family:'Poppins', Arial, sans-serif; font-size:14px; line-height:22px; font-weight:400;">Celebrating you today and every day</p>
      </td>
    </tr>

    <!-- Photo with gold ring -->
    <tr>
      <td align="center" style="padding:32px 24px 0 24px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
          <tr>
            <td bgcolor="#ffd166" style="background-color:#ffd166; padding:5px; border-radius:18px;">
              <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                <tr>
                  <td width="140" height="180" bgcolor="#dfe6f3" align="center" valign="middle"
                      style="width:140px; height:180px; background-color:#dfe6f3; border-radius:14px; font-family:'Poppins', Arial, sans-serif; font-size:13px; color:#0b3d91;">
                    <img src="{{ $photoUrl }}" alt="{{ $employee->full_name }}" width="140" height="180" border="0"
                         style="display:block; width:140px; height:180px; border:0; outline:none; text-decoration:none; border-radius:14px; -ms-interpolation-mode:bicubic;">
                  </td>
                </tr>
              </table>
            </td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Name block -->
    <tr>
      <td align="center" style="padding:20px 24px 0 24px;">
        <h2 style="margin:0; color:#0b3d91; font-family:'Poppins', Arial, sans-serif; font-size:26px; line-height:32px; font-weight:700; letter-spacing:-0.3px;">{{ $employee->full_name }}</h2>
        <p style="margin:6px 0 0 0; color:#1f8a70; font-family:'Poppins', Arial, sans-serif; font-size:15px; line-height:22px; font-weight:600;">{{ $employee->desig_name }}</p>
        <p style="margin:2px 0 0 0; color:#6b7280; font-family:'Poppins', Arial, sans-serif; font-size:13px; line-height:20px; font-weight:400;">{{ $employee->depart_name }}</p>
      </td>
    </tr>

    <!-- Wish pills -->
    <tr>
      <td align="center" style="padding:24px 24px 0 24px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center">
          <tr>
            <td bgcolor="#e8f5f1" style="background-color:#e8f5f1; border-radius:20px; padding:8px 16px; color:#1f8a70; font-family:'Poppins', Arial, sans-serif; font-size:11px; font-weight:700; letter-spacing:1px;">JOY</td>
            <td width="8" style="font-size:0; line-height:0;">&nbsp;</td>
            <td bgcolor="#eef2fb" style="background-color:#eef2fb; border-radius:20px; padding:8px 16px; color:#0b3d91; font-family:'Poppins', Arial, sans-serif; font-size:11px; font-weight:700; letter-spacing:1px;">SUCCESS</td>
            <td width="8" style="font-size:0; line-height:0;">&nbsp;</td>
            <td bgcolor="#fff6dd" style="background-color:#fff6dd; border-radius:20px; padding:8px 16px; color:#8a6100; font-family:'Poppins', Arial, sans-serif; font-size:11px; font-weight:700; letter-spacing:1px;">GOOD HEALTH</td>
          </tr>
        </table>
      </td>
    </tr>

    <!-- Message -->
    <tr>
      <td class="pad" style="padding:28px 40px 8px 40px; color:#374151; font-family:'Poppins', Arial, sans-serif; font-size:15px; line-height:26px; font-weight:400;">
        <p style="margin:0 0 14px 0; font-weight:600; color:#0b3d91;">Dear {{ $firstName }},</p>
        <p style="margin:0 0 14px 0;">On behalf of the entire Galaxy Bangladesh family, we wish you a very Happy Birthday! May this special day bring you joy, success, and good health. We hope the year ahead is filled with great achievements and happy moments in both your personal and professional life.</p>
        <p style="margin:0 0 14px 0;">Wishing you a pleasant day filled with happiness and good memories.</p>
      </td>
    </tr>

    <!-- Sign-off -->
    <tr>
      <td class="pad" style="padding:12px 40px 32px 40px; color:#374151; font-family:'Poppins', Arial, sans-serif; font-size:14px; line-height:22px;">
        <p style="margin:0; color:#6b7280;">Warm wishes,</p>
        <p style="margin:4px 0 0 0; color:#0b3d91; font-weight:700;">Human Resources Department</p>
        <p style="margin:0; font-weight:500;">Galaxy Bangladesh</p>
      </td>
    </tr>

    <!-- Footer -->
    <tr>
      <td align="center" bgcolor="#0b3d91" style="background-color:#0b3d91; padding:18px 24px; border-radius:0 0 24px 24px; color:#c9d7f2; font-family:'Poppins', Arial, sans-serif; font-size:12px; line-height:19px;">
        <a href="https://myportal.galaxybd.com" style="color:#ffd166; font-weight:600;">myportal.galaxybd.com</a>
        &nbsp;&middot;&nbsp; HRM ERP<br>
        <span style="color:#9fb3d9;">This is an automated greeting from the HR system. Please do not reply to this email.</span>
      </td>
    </tr>

  </table>
  <!-- /Card -->

</td>
</tr>
</table>

</body>
</html>
