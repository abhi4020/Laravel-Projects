<div class="sticky top-0 z-50
    bg-white/10
    backdrop-blur-xl
    border-b border-white/10">

    <div class="flex justify-between items-center px-8 py-4">

        <div>
            <h2 class="text-xl font-semibold text-white">
                Smart Delivery Management
            </h2>
        </div>

        <div class="flex items-center gap-4">

            <button class="
                p-3 rounded-xl
                bg-white/10
                hover:bg-white/20
                transition-all duration-300
                hover:scale-110">

                🔔

            </button>

            <span class="
                px-3 py-1 rounded-full
                bg-indigo-500/20
                border border-indigo-400/30">

                {{ strtoupper(auth()->user()->role) }}

            </span>

            <div class="
                px-4 py-2 rounded-xl
                bg-white/10">

                {{ auth()->user()->name }}

            </div>

            <form method="POST"
                action="{{ route('logout') }}">

                @csrf

                <button class="
                    px-4 py-2
                    rounded-xl
                    bg-red-500/20
                    hover:bg-red-500/40
                    transition-all duration-300">

                    Logout

                </button>

            </form>

        </div>

    </div>

</div>