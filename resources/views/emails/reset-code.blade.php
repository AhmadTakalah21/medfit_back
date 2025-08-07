<!-- resources/views/emails/reset-code.blade.php -->

<!DOCTYPE html>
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

</html>
