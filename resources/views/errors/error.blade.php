<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __("errors.$code.title") }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0E0E0E;
            --secondary-color: #FDA923;
        }

        body {
            background-color: var(--primary-color);
            color: #ffffff;
            font-family: 'Arial', sans-serif;
        }

        .error-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 1rem;
        }

        .logo {
            max-width: 150px;
            margin-bottom: 2rem;
        }

        .error-code {
            font-size: 6rem;
            font-weight: bold;
            color: var(--secondary-color);
            animation: pulse 2s infinite;
        }

        .error-message {
            font-size: 1.5rem;
            margin-top: 1rem;
            max-width: 600px;
        }

        .back-button {
            margin-top: 2rem;
            padding: 0.75rem 2rem;
            background-color: var(--secondary-color);
            color: var(--primary-color);
            font-weight: bold;
            border-radius: 9999px;
            transition: background-color 0.3s ease;
        }

        .back-button:hover {
            background-color: #e59620;
        }

        .lang-switcher {
            position: absolute;
            top: 1rem;
            {{ app()->getLocale() == 'ar' ? 'left' : 'right' }}: 1rem;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        @media (max-width: 640px) {
            .error-code {
                font-size: 4rem;
            }

            .error-message {
                font-size: 1.2rem;
            }

            .logo {
                max-width: 100px;
            }
        }
    </style>
</head>

<body>
    <div class="lang-switcher">
        <a href="{{ route('setLocale', 'en') }}"
            class="{{ app()->getLocale() == 'en' ? 'font-bold' : '' }} text-white">English</a>
        <span class="text-white mx-2">|</span>
        <a href="{{ route('setLocale', 'ar') }}"
            class="{{ app()->getLocale() == 'ar' ? 'font-bold' : '' }} text-white">العربية</a>
    </div>

    <div class="error-container">
        <img src="{{ asset('storage/logos/logo/dark.svg') }}" alt="Logo" class="logo">

        <h1 class="error-code">{{ $code }}</h1>
        <h2 class="text-2xl font-bold">{{ __("errors.$code.title") }}</h2>
        <p class="error-message">{{ __("errors.$code.message") }}</p>

        @if (isset($exceptionKey))
            <p class="mt-4 text-sm text-gray-400">
                {{ __('errors.exception_key_label') }}: <span class="font-mono">{{ $exceptionKey }}</span>
            </p>
        @endif


        <a href="#" class="back-button">{{ __("errors.$code.back_to_home") }}</a>
    </div>

    <script>
        // إضافة تأثير تحريك خفيف عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', () => {
            const errorCode = document.querySelector('.error-code');
            errorCode.style.opacity = 0;
            setTimeout(() => {
                errorCode.style.transition = 'opacity 1s ease';
                errorCode.style.opacity = 1;
            }, 100);
        });
    </script>
</body>

</html>
