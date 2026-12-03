<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-white">
            🚚 Partner Dashboard
        </h1>

        <p class="text-gray-300 mt-2">
            Welcome back, {{ auth()->user()->name }}
        </p>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="
            bg-white/10
            backdrop-blur-lg
            border border-white/20
            rounded-3xl
            p-6
            hover:scale-105
            transition-all
            hover:shadow-[0_0_25px_rgba(59,130,246,0.8)]
        ">

            <p class="text-gray-300">
                Assigned Orders
            </p>

            <h2 class="text-5xl font-bold text-white mt-3">
                {{ $assignedOrders }}
            </h2>

        </div>

        <div class="
            bg-white/10
            backdrop-blur-lg
            border border-white/20
            rounded-3xl
            p-6
            hover:scale-105
            transition-all
            hover:shadow-[0_0_25px_rgba(168,85,247,0.8)]
        ">

            <p class="text-gray-300">
                Picked Orders
            </p>

            <h2 class="text-5xl font-bold text-white mt-3">
                {{ $pickedOrders }}
            </h2>

        </div>

        <div class="
            bg-white/10
            backdrop-blur-lg
            border border-white/20
            rounded-3xl
            p-6
            hover:scale-105
            transition-all
            hover:shadow-[0_0_25px_rgba(34,197,94,0.8)]
        ">

            <p class="text-gray-300">
                Delivered Orders
            </p>

            <h2 class="text-5xl font-bold text-white mt-3">
                {{ $deliveredOrders }}
            </h2>

        </div>

        <div class="
            bg-white/10
            backdrop-blur-lg
            border border-white/20
            rounded-3xl
            p-6
            hover:scale-105
            transition-all
            hover:shadow-[0_0_25px_rgba(249,115,22,0.8)]
        ">

            <p class="text-gray-300">
                Total Earnings
            </p>

            <h2 class="text-5xl font-bold text-green-400 mt-3">
                ₹{{ $totalEarnings }}
            </h2>

        </div>

    </div>

    <div class="
        mt-8
        bg-white/10
        backdrop-blur-lg
        border border-white/20
        rounded-3xl
        p-8
    ">

        <h2 class="text-2xl font-bold text-white mb-4">
            Delivery Progress
        </h2>

        <div class="mb-6">

            <div class="flex justify-between text-white mb-2">

                <span>
                    Assigned
                </span>

                <span>
                    25%
                </span>

            </div>

            <div class="w-full bg-gray-700 rounded-full h-4">

                <div
                    class="bg-blue-500 h-4 rounded-full"
                    style="width:25%">
                </div>

            </div>

        </div>

        <div class="mb-6">

            <div class="flex justify-between text-white mb-2">

                <span>
                    Picked
                </span>

                <span>
                    75%
                </span>

            </div>

            <div class="w-full bg-gray-700 rounded-full h-4">

                <div
                    class="bg-purple-500 h-4 rounded-full"
                    style="width:75%">
                </div>

            </div>

        </div>

        <div>

            <div class="flex justify-between text-white mb-2">

                <span>
                    Delivered
                </span>

                <span>
                    100%
                </span>

            </div>

            <div class="w-full bg-gray-700 rounded-full h-4">

                <div
                    class="bg-green-500 h-4 rounded-full"
                    style="width:100%">
                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>