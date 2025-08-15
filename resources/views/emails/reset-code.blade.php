<!-- resources/views/emails/reset-code.blade.php -->

{{-- <!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.reset_code_subject') }}</title>
</head>

<body>
    <p>{{ __('messages.hello') }}</p>
    <p>{{ __('messages.your_reset_code_is') }}</p>
    <h2>{{ $code }}</h2>
    <p>{{ __('messages.code_expiry_notice') }}</p>
</body>

</html> --}}
<!-- resources/views/emails/reset-code.blade.php -->
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.reset_code_subject') }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f8fa;
            font-family: 'Cairo', 'Tahoma', sans-serif;
            color: #333333;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f5f8fa;
            padding-bottom: 40px;
        }

        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .header {
            background-color: #0f766e;
            /* teal-700 */
            padding: 24px 0;
            text-align: center;
        }

        .header img {
            height: 48px;
            width: auto;
        }

        .content {
            padding: 32px 24px;
        }

        .code-box {
            text-align: center;
            margin: 24px 0;
        }

        .code {
            display: inline-block;
            background-color: #f0fdfa;
            /* teal-50 */
            color: #0f766e;
            /* teal-700 */
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 4px;
            padding: 12px 24px;
            border-radius: 8px;
            border: 2px dashed #0f766e;
        }

        .footer {
            background-color: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            text-align: center;
            padding: 16px 24px;
        }

        .footer a {
            color: #0f766e;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <center class="wrapper">
        <table class="main" width="100%" cellpadding="0" cellspacing="0">
            <!-- Header -->
            <tr>
                <td class="header">
                    <img src="{{ $message->embed(public_path('images/logo/logo.png')) }}" alt="Medfit Logo">
                </td>
            </tr>

            <!-- Content -->
            <tr>
                <td class="content">
                    <p style="font-size: 18px; margin-bottom: 8px;">
                        {{ __('messages.hello') }}
                    </p>
                    <p style="margin-bottom: 20px;">
                        {{ __('messages.your_reset_code_is') }}
                    </p>

                    <div class="code-box">
                        <span class="code">{{ $code }}</span>
                    </div>

                    <p style="font-size: 14px; color: #6b7280;">
                        {{ __('messages.code_expiry_notice') }}
                    </p>

                    <p style="font-size: 14px; margin-top: 32px;">
                        {{ __('messages.thank_you') }}<br>
                        <strong>{{ __('messages.medfit_team') }}</strong>
                    </p>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td class="footer">
                    {{ __('messages.code_expiry_notice1') }} <br>
                    Medfit &copy; {{ date('Y') }}
                </td>
            </tr>
        </table>
    </center>
</body>

</html>
{{-- <a href="{{ config('app.url') }}"></a> --}}
