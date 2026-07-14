<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'GKEdema') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])


        <style>
            .login-bg {
                background-image: url('/storage/images/gkedema.png');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                position: relative;
            }
            .login-bg::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.3) 100%);
                z-index: 0;
            }
            .login-card {
                position: relative;
                z-index: 1;
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                border-radius: 1rem;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
                padding: 2rem;
                width: 100%;
                max-width: 28rem;
            }
            .login-title {
                font-size: 1.5rem;
                font-weight: 700;
                color: #ffffff;
                text-align: center;
                margin-bottom: 0.5rem;
                text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            }
            .login-subtitle {
                font-size: 0.875rem;
                color: rgba(255, 255, 255, 0.85);
                text-align: center;
                margin-bottom: 1.5rem;
                text-shadow: 0 1px 2px rgba(0,0,0,0.3);
            }
            .login-card input[type="email"],
            .login-card input[type="password"],
            .login-card input[type="text"] {
                background: rgba(255, 255, 255, 0.2) !important;
                border: 1px solid rgba(255, 255, 255, 0.3) !important;
                color: #ffffff !important;
            }
            .login-card input[type="email"]::placeholder,
            .login-card input[type="password"]::placeholder,
            .login-card input[type="text"]::placeholder {
                color: rgba(255, 255, 255, 0.5) !important;
            }
            .login-card input[type="email"]:focus,
            .login-card input[type="password"]:focus,
            .login-card input[type="text"]:focus {
                background: rgba(255, 255, 255, 0.25) !important;
                border-color: rgba(255, 255, 255, 0.5) !important;
                box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.2) !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="login-bg min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <div class="login-card">
                <div class="text-center mb-6">
                    <div class="mx-auto w-16 h-16 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-full flex items-center justify-center shadow-lg mb-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h1 class="login-title">{{ config('GKE Efrata Dema','GKE Efrata Dema' ) }}</h1>
                    
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
