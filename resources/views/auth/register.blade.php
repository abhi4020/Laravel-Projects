<x-guest-layout>

    <div class="text-center mb-8">

        <div class="text-6xl mb-4">
            🚚
        </div>

        <h1 class="text-4xl font-bold text-white">
            Create Account
        </h1>

        <p class="text-gray-300 mt-2">
            Join the Smart Delivery Platform
        </p>

    </div>

    <form method="POST"
          action="{{ route('register') }}"
          id="registerForm">

        @csrf

        <!-- Name -->

        <div class="mb-5">

            <label class="block text-white mb-2">
                Full Name
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                placeholder="Enter your full name"
                class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">

            <x-input-error :messages="$errors->get('name')" class="mt-2"/>

        </div>

        <!-- Email -->

        <div class="mb-5">

            <label class="block text-white mb-2">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                placeholder="Enter your email"
                class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">

            <x-input-error :messages="$errors->get('email')" class="mt-2"/>

        </div>

        <!-- Password -->

        <div class="mb-5">

            <label class="block text-white mb-2">
                Password
            </label>

            <div class="relative">

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="Create password"
                    class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">

                <button
                    type="button"
                    onclick="togglePassword('password')"
                    class="absolute right-5 top-4 text-gray-300">

                    👁️

                </button>

            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2"/>

        </div>

        <!-- Confirm Password -->

        <div class="mb-8">

            <label class="block text-white mb-2">
                Confirm Password
            </label>

            <div class="relative">

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="Confirm password"
                    class="w-full px-5 py-4 rounded-2xl bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">

                <button
                    type="button"
                    onclick="togglePassword('password_confirmation')"
                    class="absolute right-5 top-4 text-gray-300">

                    👁️

                </button>

            </div>

        </div>

        <!-- Register Button -->

        <button
            id="registerBtn"
            class="w-full py-4 rounded-2xl bg-indigo-600 text-white font-bold text-lg transition-all duration-300 hover:scale-105 hover:shadow-[0_0_25px_rgba(99,102,241,0.9)]">

            Create Account

        </button>

        <!-- Login Link -->

        <div class="text-center mt-8 text-gray-300">

            Already have an account?

            <a
                href="{{ route('login') }}"
                class="text-indigo-400 hover:text-indigo-300 font-semibold">

                Login

            </a>

        </div>

    </form>

    <script>

        function togglePassword(id){

            const field = document.getElementById(id);

            field.type =
                field.type === 'password'
                ? 'text'
                : 'password';

        }

        document
            .getElementById('registerForm')
            .addEventListener('submit', function(){

                document
                    .getElementById('registerBtn')
                    .innerHTML =
                    '⏳ Creating Account...';

            });

    </script>

</x-guest-layout>