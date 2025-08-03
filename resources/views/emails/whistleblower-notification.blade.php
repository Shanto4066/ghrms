<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Whistleblower Report Notification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif; line-height: 1.6;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f4f4">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table width="600" cellpadding="0" cellspacing="0" border="0" bgcolor="#ffffff" style="border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
                    <!-- Header -->
                    <tr>
                        <td align="center" bgcolor="#667eea" style="padding: 30px 20px; color: white; font-size: 24px; font-weight: bold; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            🚨 Whistleblower Report Notification
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px 20px;">
                            <!-- Alert Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 20px;">
                                <tr>
                                    <td style="background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; padding: 15px;">
                                        <strong style="color: #856404;">⚠️ Important:</strong>
                                        <span style="color: #856404;">A new whistleblower report has been submitted and requires your immediate attention.</span>
                                    </td>
                                </tr>
                            </table>

                            <!-- Info Section -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8f9fa; border-radius: 5px; padding: 20px; margin-bottom: 20px;">
                                <tr>
                                    <td>
                                        <h3 style="margin-top: 0; color: #495057; font-size: 18px;">Report Details</h3>

                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="padding: 10px 0; border-bottom: 1px solid #e9ecef;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <td width="30%" style="font-weight: bold; color: #495057;">Subject:</td>
                                                            <td width="70%" style="color: #6c757d;">{{ $threadData['subject'] }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 10px 0; border-bottom: 1px solid #e9ecef;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <td width="30%" style="font-weight: bold; color: #495057;">Category:</td>
                                                            <td width="70%" style="color: #6c757d;">{{ $threadData['category_name'] ?? 'N/A' }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 10px 0; border-bottom: 1px solid #e9ecef;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <td width="30%" style="font-weight: bold; color: #495057;">Submitted:</td>
                                                            <td width="70%" style="color: #6c757d;">{{ \Carbon\Carbon::parse($threadData['created_at'])->format('d-M-Y h:i A') }}</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            @if($threadData['attachment_path'])
                                            <tr>
                                                <td style="padding: 10px 0;">
                                                    <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                                        <tr>
                                                            <td width="30%" style="font-weight: bold; color: #495057;">Attachment:</td>
                                                            <td width="70%" style="color: #28a745;">✅ Included</td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Message Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #e3f2fd; border-left: 4px solid #2196f3; padding: 15px; margin: 20px 0;">
                                <tr>
                                    <td>
                                        <h4 style="margin-top: 0; color: #1976d2; font-size: 16px;">Message Content:</h4>
                                        <p style="margin-bottom: 0; white-space: pre-wrap; color: #333;">{{ $threadData['message'] }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px; text-align: center; color: #6c757d; font-size: 14px;">
                            <p style="margin: 0 0 10px 0;">This is an automated notification from the Whistleblower System.</p>
                            <p style="margin: 0;">© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
