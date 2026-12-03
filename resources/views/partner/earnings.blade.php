<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-white">
            💰 Earnings Dashboard
        </h1>

        <p class="text-gray-300 mt-2">
            Track your delivery income
        </p>

    </div>

    <!-- Top Cards -->

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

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
                Total Earnings
            </p>

            <h2 class="text-5xl font-bold text-green-400 mt-3">
                ₹{{ $total }}
            </h2>

        </div>

        <div class="
            bg-white/10
            backdrop-blur-lg
            border border-white/20
            rounded-3xl
            p-6
        ">

            <p class="text-gray-300">
                Total Deliveries
            </p>

            <h2 class="text-5xl font-bold text-white mt-3">
                {{ $earnings->count() }}
            </h2>

        </div>

        <div class="
            bg-white/10
            backdrop-blur-lg
            border border-white/20
            rounded-3xl
            p-6
        ">

            <p class="text-gray-300">
                Avg Per Delivery
            </p>

            <h2 class="text-5xl font-bold text-blue-400 mt-3">
                ₹{{ $earnings->count() ? round($total / $earnings->count()) : 0 }}
            </h2>

        </div>

    </div>

    <!-- Earnings Table -->

    <div class="
        bg-white/10
        backdrop-blur-lg
        border border-white/20
        rounded-3xl
        overflow-hidden
        shadow-xl
    ">

        <table class="w-full text-white">

            <thead>

                <tr class="border-b border-white/10">

                    <th class="p-5 text-left">
                        Order ID
                    </th>

                    <th class="p-5 text-left">
                        Amount
                    </th>

                    <th class="p-5 text-left">
                        Date
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($earnings as $earning)

                    <tr class="
                        border-b border-white/10
                        hover:bg-white/5
                        transition-all
                    ">

                        <td class="p-5">
                            #{{ $earning->order_id }}
                        </td>

                        <td class="p-5 text-green-400 font-bold">
                            ₹{{ $earning->amount }}
                        </td>

                        <td class="p-5">
                            {{ $earning->created_at->format('d M Y') }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3"
                            class="text-center p-8 text-gray-400">

                            No earnings found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>