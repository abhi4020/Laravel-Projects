<x-app-layout>

<div class="max-w-5xl mx-auto px-6 py-8">

    <!-- Header -->

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-white">
            👤 Partner Profile
        </h1>

        <p class="text-gray-300 mt-2">
            Manage your delivery partner information
        </p>

    </div>

    @if(session('success'))

        <div class="
            mb-6
            bg-green-500/20
            border border-green-500/30
            text-green-300
            px-4 py-3
            rounded-xl
        ">
            {{ session('success') }}
        </div>

    @endif

    <div class="
        bg-white/10
        backdrop-blur-lg
        border border-white/20
        rounded-3xl
        p-8
        shadow-xl
    ">

        <div class="flex flex-col items-center mb-8">

            <div class="
                w-28 h-28
                rounded-full
                bg-indigo-600
                flex items-center justify-center
                text-4xl
                font-bold
                text-white
                shadow-lg
            ">

                {{ strtoupper(substr(auth()->user()->name,0,1)) }}

            </div>

            <h2 class="text-2xl font-bold text-white mt-4">
                {{ auth()->user()->name }}
            </h2>

            <p class="text-gray-400">
                {{ auth()->user()->email }}
            </p>

        </div>

        <form method="POST"
              action="{{ route('partner.profile.store') }}">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <label class="block text-white mb-2">
                        Full Name
                    </label>

                    <input
                        type="text"
                        value="{{ auth()->user()->name }}"
                        disabled
                        class="
                        w-full
                        px-4 py-3
                        rounded-xl
                        bg-white/10
                        border border-white/20
                        text-white
                        ">

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        value="{{ auth()->user()->email }}"
                        disabled
                        class="
                        w-full
                        px-4 py-3
                        rounded-xl
                        bg-white/10
                        border border-white/20
                        text-white
                        ">

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        required
                        class="
                        w-full
                        px-4 py-3
                        rounded-xl
                        bg-white/10
                        border border-white/20
                        text-white
                        focus:ring-2
                        focus:ring-indigo-500
                        "
                        placeholder="Enter phone number">

                </div>

                <div>

                    <label class="block text-white mb-2">
                        Vehicle Type
                    </label>

                    <select
    name="vehicle_type"
    required
    class="
    w-full
    px-4 py-3
    rounded-xl
    bg-slate-800
    border border-white/20
    text-white
    focus:ring-2
    focus:ring-indigo-500
    focus:border-indigo-500
    ">

    <option value="" class="text-black">
        Select Vehicle
    </option>

    <option value="Bike" class="text-black">
        Bike
    </option>

    <option value="Scooter" class="text-black">
        Scooter
    </option>

    <option value="Car" class="text-black">
        Car
    </option>

</select>

                </div>

            </div>

            <div class="mt-8">

                <button
                    type="submit"
                    class="
                    px-6 py-3
                    bg-indigo-600
                    text-white
                    rounded-xl
                    font-semibold
                    transition-all
                    duration-300
                    hover:scale-105
                    hover:shadow-[0_0_20px_rgba(99,102,241,0.8)]
                    ">

                    Save Profile

                </button>

            </div>

        </form>

    </div>

</div>

</x-app-layout>