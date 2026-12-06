<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $replySubject }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; background:#ffffff; border-radius:10px; overflow:hidden; border:1px solid #e5e7eb;">
                    <tr>
                        <td style="background:#800020; padding:20px 28px; color:#ffffff;">
                            <h1 style="margin:0; font-size:20px; letter-spacing:0.5px;">L.A.I. TECH</h1>
                            <p style="margin:4px 0 0 0; font-size:12px; opacity:0.9;">Laboratoire et Atelier des Innovations Technologiques</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 16px 0; font-size:15px;">Bonjour <strong>{{ $recipientName }}</strong>,</p>
                            <div style="font-size:15px; line-height:1.65; color:#111827; margin-bottom:24px;">
                                {!! nl2br(e($replyMessage)) !!}
                            </div>

                            <div style="background:#f9fafb; border-left:4px solid #800020; padding:14px 16px; border-radius:4px; margin-bottom:24px;">
                                <p style="margin:0 0 6px 0; font-size:12px; font-weight:bold; color:#6b7280; text-transform:uppercase;">
                                    Rappel de votre {{ $originalContextLabel }}
                                </p>
                                <p style="margin:0; font-size:13px; line-height:1.5; color:#4b5563;">
                                    {!! nl2br(e($originalMessage)) !!}
                                </p>
                            </div>

                            <p style="margin:0; font-size:13px; color:#6b7280;">
                                Cordialement,<br>
                                <strong style="color:#111827;">L'équipe {{ $siteSettings->site_name ?? 'L.A.I. TECH' }}</strong><br>
                                {{ $siteSettings->address ?? 'Goma, RDC' }} • {{ $siteSettings->phone ?? '+243 993676906' }} • {{ $siteSettings->email ?? 'laitech64@gmail.com' }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
