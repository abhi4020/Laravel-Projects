<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Smart Delivery System') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body
class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-900 to-slate-950 flex items-center justify-center overflow-hidden">

    <!-- Animated Background -->
    <div class="absolute inset-0 overflow-hidden">

        <div class="absolute w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl top-10 -left-24 animate-pulse"></div>

        <div class="absolute w-[500px] h-[500px] bg-cyan-500/20 rounded-full blur-3xl bottom-0 right-0 animate-pulse"></div>

        <div class="absolute w-72 h-72 bg-purple-500/20 rounded-full blur-3xl top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>

    </div>

    <!-- Main Card -->
    <div
    class="relative z-10 w-full max-w-6xl mx-6 rounded-3xl overflow-hidden bg-white/10 backdrop-blur-xl border border-white/20 shadow-[0_0_50px_rgba(99,102,241,0.4)]">

        <div class="grid lg:grid-cols-2">

            <!-- Left Side -->
            <div
            class="hidden lg:flex flex-col justify-center items-center p-16 bg-gradient-to-br from-indigo-700/30 to-cyan-700/20">

                <div class="text-8xl mb-6">
                    🚚
                </div>

                <h1 class="text-5xl font-extrabold text-white text-center">

                    Smart Delivery

                </h1>

                <p class="mt-6 text-lg text-gray-300 text-center leading-8">

                    Fast deliveries.

                    Smart partner assignment.

                    Live tracking.

                    Real-time analytics.

                </p>

                <div class="mt-10 flex gap-6">

                    <div class="bg-white/10 rounded-2xl p-5 text-center">

                        <div class="text-3xl">
                            📦
                        </div>

                        <p class="text-white mt-2">
                            Orders
                        </p>

                    </div>

                    <div class="bg-white/10 rounded-2xl p-5 text-center">

                        <div class="text-3xl">
                            🚚
                        </div>

                        <p class="text-white mt-2">
                            Partners
                        </p>

                    </div>

                    <div class="bg-white/10 rounded-2xl p-5 text-center">

                        <div class="text-3xl">
                            📍
                        </div>

                        <p class="text-white mt-2">
                            Tracking
                        </p>

                    </div>

                </div>

            </div>

            <!-- Right Side -->
            <div class="p-10 lg:p-14">

                {{ $slot }}

            </div>

        </div>

    </div>

</body>

</html>