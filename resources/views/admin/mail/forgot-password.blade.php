<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Password Reset') }}</title>
    <style>
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
        }

        body {
            height: 100% !important;
            margin: 0;
            padding: 0;
            width: 100% !important;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #121212; /* dark background, ash remove */
        }

        .button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        @media screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                padding: 20px !important;
            }
        }
    </style>
</head>

<body style="margin:0; padding:0; background-color:#121212;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="min-height:100vh;">
        <tr>
            <td align="center" valign="middle" style="padding:40px 20px;">

                <table border="0" cellpadding="0" cellspacing="0" width="100%"
                    style="max-width: 600px; background-color: #1a1a1a; border-radius: 12px; border:1px solid rgba(255,255,255,0.1); overflow:hidden;">
                    <tr>
                        <td align="center" style="padding: 40px; text-align:center; color:white;">

                            <h1 style="font-size:28px; margin-top:0; margin-bottom:20px; font-weight:600;">
                               {{__('Reset Your Password')}}
                            </h1>

                            <p style="font-size:16px; line-height:1.8; margin-bottom:30px;"> {{ __('Hello')}} <strong>{{ $user->name }}</strong>,<br>
                                 {{ __('You requested a password reset. Click the button below to reset your password.')}}
                            </p>

                            @if(isset($reset_link))
                                <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center"
                                    style="margin-top:20px; margin-bottom:20px;">
                                    <tr>
                                        <td align="center">
                                            <center>
                                                <table border="0" cellspacing="0" cellpadding="0">
                                                    <tr>
                                                        <td align="center"
                                                            style="border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                            <a href="{{ $reset_link }}" target="_blank"
                                                                style="display: inline-block; padding: 15px 30px; font-family: 'Segoe UI', sans-serif; font-size: 16px; color: #ffffff; text-decoration: none; font-weight: bold; border-radius: 8px;">
                                                                {{ __(' Reset Password')}}
                                                            </a>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </center>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <p style="font-size:16px; line-height:1.8; margin-top:30px; margin-bottom:20px; color:#ccc;">
                                {{ __('If you did not request a password reset, you can safely ignore this email.')}}

                            </p>

                            <div style="margin-top:30px; padding-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
                                <p style="font-size:14px; color:#aaa; margin:0;">
                                   {{ __(' Best regards,')}} <br>
                                    <strong>{{ config('app.name') }}</strong>
                                </p>
                            </div>

                        </td>
                    </tr>
                </table>

            </td>
        </tr>
    </table>

</body>
</html>
