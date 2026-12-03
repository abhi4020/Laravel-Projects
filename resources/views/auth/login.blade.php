<x-guest-layout>

    <div class="text-center mb-8">

        <div class="text-6xl mb-4">
            🔐
        </div>

        <h1 class="text-4xl font-bold text-white">
            Welcome Back
        </h1>

        <p class="text-gray-300 mt-2">
            Sign in to your Smart Delivery account
        </p>

    </div>

    <x-auth-session-status
        class="mb-4"
        :status="session('status')" />

    <form method="POST"
          action="{{ route('login') }}"
          id="loginForm">

        @csrf

        <!-- Email -->

        <div class="mb-6">

            <label class="block text-white mb-2">
                Email Address
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                class="
                w-full
                px-5
                py-4
                rounded-2xl
                bg-white/10
                border
                border-white/20
                text-white
                placeholder-gray-400
                focus:ring-2
                focus:ring-indigo-500
                focus:border-indigo-500
                outline-none
                transition-all
                "
                placeholder="Enter your email">

            <x-input-error
                :messages="$errors->get('email')"
                class="mt-2" />

        </div>

        <!-- Password -->

        <div class="mb-6">

            <label class="block text-white mb-2">
                Password
            </label>

            <div class="relative">

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="
                    w-full
                    px-5
                    py-4
                    rounded-2xl
                    bg-white/10
                    border
                    border-white/20
                    text-white
                    placeholder-gray-400
                    focus:ring-2
                    focus:ring-indigo-500
                    focus:border-indigo-500
                    outline-none
                    transition-all
                    "
                    placeholder="Enter your password">

                <button
                    type="button"
                    onclick="togglePassword()"
                    class="absolute right-5 top-4 text-gray-300">

                    👁️

                </button>

            </div>

            <x-input-error
                :messages="$errors->get('password')"
                class="mt-2" />

        </div>

        <!-- Remember Me -->

        <div class="flex justify-between items-center mb-8">

            <label class="flex items-center gap-2 text-gray-300">

                <input
                    type="checkbox"
                    name="remember"
                    class="rounded">

                Remember Me

            </label>

            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="text-indigo-400 hover:text-indigo-300">

                    Forgot Password?

                </a>

            @endif

        </div>

        <!-- Login Button -->

        <button
            id="loginBtn"
            class="
            w-full
            py-4
            rounded-2xl
            bg-indigo-600
            text-white
            font-bold
            text-lg
            transition-all
            duration-300
            hover:scale-105
            hover:shadow-[0_0_25px_rgba(99,102,241,0.9)]
            ">

            Login

        </button>

        <!-- Register -->

        <div class="text-center mt-8 text-gray-300">

            Don't have an account?

            <a
                href="{{ route('register') }}"
                class="text-indigo-400 hover:text-indigo-300 font-semibold">

                Register

            </a>

        </div>

    </form>

    <script>

        function togglePassword(){

            let pass =
                document.getElementById('password');

            pass.type =
                pass.type === 'password'
                ? 'text'
                : 'password';

        }

        document
            .getElementById('loginForm')
            .addEventListener('submit', function(){

                document
                    .getElementById('loginBtn')
                    .innerHTML =
                    '⏳ Signing In...';

            });

    </script>

</x-guest-layout>