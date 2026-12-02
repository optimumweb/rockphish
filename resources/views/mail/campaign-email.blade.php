@php
    // The campaign's "from name" doubles as the sender branding shown in the
    // header. Fall back to the configured app name so the header is never empty.
    $senderName = $campaign->from_name ?? config('app.name');
    $year = now()->year;
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $campaign->subject }}</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        /* Client resets */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; }
        table { border-collapse: collapse !important; }
        body { margin: 0 !important; padding: 0 !important; width: 100% !important; }

        /* The campaign body is author-supplied HTML; give its elements sane,
           email-safe defaults so even plain content reads as a real message. */
        .email-body { color: #3a3f4a; font-size: 16px; line-height: 1.6; }
        .email-body p { margin: 0 0 16px; }
        .email-body a { color: #2563eb; }
        .email-body h1, .email-body h2, .email-body h3 { color: #1b1f27; line-height: 1.3; margin: 0 0 16px; }
        .email-body img { max-width: 100%; }

        @media screen and (max-width: 600px) {
            .container { width: 100% !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f2f4f7;">
    <!-- Preheader: shown as the inbox preview snippet, hidden in the body. -->
    <div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; line-height:1px; color:#f2f4f7; opacity:0;">
        {{ $campaign->subject }}&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f2f4f7;">
        <tr>
            <td align="center" style="padding:32px 16px;">

                <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
                <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; margin:0 auto;">

                    <!-- Header -->
                    <tr>
                        <td class="px" style="padding:4px 40px 16px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
                            <span style="font-size:20px; font-weight:700; color:#1b1f27; letter-spacing:-0.2px;">
                                {{ $senderName }}
                            </span>
                        </td>
                    </tr>

                    <!-- Card -->
                    <tr>
                        <td style="padding:0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#ffffff; border:1px solid #e6e8ec; border-radius:12px;">
                                <!-- Accent bar -->
                                <tr>
                                    <td style="height:4px; background-color:#2563eb; border-radius:12px 12px 0 0; font-size:0; line-height:0;">&nbsp;</td>
                                </tr>
                                <!-- Content -->
                                <tr>
                                    <td class="email-body px" style="padding:36px 40px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#3a3f4a; font-size:16px; line-height:1.6;">
                                        {!! $body !!}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td class="px" style="padding:24px 40px 8px; font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif; color:#9199a5; font-size:12px; line-height:1.6;">
                            <p style="margin:0 0 8px;">
                                You are receiving this email because this address is associated with an account.
                            </p>
                            <p style="margin:0;">
                                &copy; {{ $year }} {{ $senderName }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
                <!--[if mso]></td></tr></table><![endif]-->

            </td>
        </tr>
    </table>

    @isset($openedPath)
        <img src="{{ $openedPath }}" width="1" height="1" alt="" style="display:block; width:1px; height:1px; border:0;" />
    @endisset
</body>
</html>
