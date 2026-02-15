<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>New Contact Submission</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family:Arial, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:40px 0;">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">

<!-- Header -->
<tr>
<td style="background:linear-gradient(90deg,#0d6efd,#0a58ca); padding:20px; text-align:center;">
<h2 style="color:#ffffff; margin:0; font-size:22px;">
New Contact Form Submission
</h2>
</td>
</tr>

<!-- Body -->
<tr>
<td style="padding:30px;">

<table width="100%" cellpadding="0" cellspacing="0" style="font-size:15px; color:#333;">

<tr>
<td style="padding:12px 0; border-bottom:1px solid #eee;">
<strong style="color:#0d6efd;">Name:</strong><br>
{{ $data['name'] }}
</td>
</tr>

<tr>
<td style="padding:12px 0; border-bottom:1px solid #eee;">
<strong style="color:#0d6efd;">Email:</strong><br>
{{ $data['email'] }}
</td>
</tr>

<tr>
<td style="padding:12px 0; border-bottom:1px solid #eee;">
<strong style="color:#0d6efd;">Subject:</strong><br>
{{ $data['subject'] }}
</td>
</tr>

<tr>
<td style="padding:12px 0;">
<strong style="color:#0d6efd;">Message:</strong><br>
<div style="margin-top:8px; background:#f8f9fa; padding:15px; border-radius:6px; line-height:1.6;">
{{ $data['message'] }}
</div>
</td>
</tr>

</table>

</td>
</tr>

<!-- Footer -->
<tr>
<td style="background:#f1f3f5; text-align:center; padding:15px; font-size:12px; color:#6c757d;">
This email was generated from your website contact form.
</td>
</tr>

</table>

</td>
</tr>
</table>

</body>
</html>