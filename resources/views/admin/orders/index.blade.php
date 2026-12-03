<x-app-layout>

    <div class="max-w-7xl mx-auto px-6 py-8">

        <div class="flex justify-between items-center mb-8">

            <div>
                <h1 class="text-4xl font-bold text-white">
                    📦 Orders Management
                </h1>

                <p class="text-gray-300 mt-2">
                    Manage and assign delivery orders
                </p>
            </div>

            <a href="{{ route('orders.create') }}" class="
           px-5 py-3
           rounded-xl
           bg-indigo-600
           text-white
           font-semibold
           transition-all duration-300
           hover:scale-105
           hover:shadow-[0_0_20px_rgba(99,102,241,0.8)]
           ">

                + Create Order

            </a>

        </div>

        @if (session('success'))
            <div class="
                        mb-6
                        bg-green-500/20
                        border border-green-500/30
                        text-green-300
                        px-4 py-3
                        rounded-xl">

                {{ session('success') }}

            </div>
        @endif

        <!-- Search Form -->
        <form method="GET" action="{{ route('orders.index') }}" class="mb-6">

            <div class="flex gap-4">

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by customer name or phone..." class="
                w-full
                px-4 py-3
                rounded-xl
                bg-white/10
                border border-white/20
                text-white
                placeholder-gray-400
                focus:outline-none
                focus:ring-2
                focus:ring-indigo-500
                ">

                <button type="submit" class="
                px-6 py-3
                bg-indigo-600
                rounded-xl
                text-white
                font-semibold
                hover:scale-105
                transition-all duration-300
                hover:shadow-[0_0_20px_rgba(99,102,241,0.8)]
                ">

                    Search

                </button>

            </div>

        </form>

        <!-- Orders Table -->
        <div class="
        bg-white/10
        backdrop-blur-lg
        border border-white/20
        rounded-3xl
        overflow-hidden
        shadow-xl">

            <table class="w-full text-white">

                <thead>

                    <tr class="border-b border-white/10">

                        <th class="p-5 text-left">
                            Customer
                        </th>

                        <th class="p-5 text-left">
                            Phone
                        </th>

                        <th class="p-5 text-left">
                            Address
                        </th>

                        <th class="p-5 text-left">
                            Status
                        </th>

                        <th class="p-5 text-left">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($orders as $order)
                        <tr class="
                                                        border-b border-white/10
                                                        hover:bg-white/5
                                                        transition-all duration-300">

                            <td class="p-5 font-semibold">
                                {{ $order->customer_name }}
                            </td>

                            <td class="p-5">
                                {{ $order->customer_phone }}
                            </td>

                            <td class="p-5">
                                {{ $order->delivery_address }}
                            </td>

                            <td class="p-5">

                                <span class="
                                                                px-3 py-1
                                                                rounded-full
                                                                text-sm
                                                                font-semibold

                                                                @if ($order->status == 'pending') bg-yellow-500/20 text-yellow-300 @endif

                                                                @if ($order->status == 'assigned') bg-blue-500/20 text-blue-300 @endif

                                                                @if ($order->status == 'picked') bg-purple-500/20 text-purple-300 @endif

                                                                @if ($order->status == 'delivered') bg-green-500/20 text-green-300 @endif
                                                            ">

                                    {{ ucfirst($order->status) }}

                                </span>

                            </td>

                            <td class="p-5">

                                <div class="flex gap-3">

                                    <a href="{{ route('orders.assign.form', $order->id) }}" class="
                                                                   px-4 py-2
                                                                   rounded-lg
                                                                   bg-blue-600
                                                                   text-white
                                                                   text-sm
                                                                   transition-all duration-300
                                                                   hover:scale-105">

                                        Assign

                                    </a>

                                    <form method="POST" action="{{ route('orders.auto.assign', $order->id) }}">

                                        @csrf

                                        <button type="submit" class="
                                                                        px-4 py-2
                                                                        rounded-lg
                                                                        bg-purple-600
                                                                        text-white
                                                                        text-sm
                                                                        transition-all duration-300
                                                                        hover:scale-105
                                                                        hover:shadow-[0_0_15px_rgba(168,85,247,0.8)]
                                                                        ">

                                            Auto Assign

                                        </button>

                                        <a href="{{ route('orders.invoice', $order->id) }}" class="
                                   px-4 py-2
                                   rounded-lg
                                   bg-green-600
                                   text-white
                                   text-sm
                                   transition-all duration-300
                                   hover:scale-105">

                                            Invoice

                                        </a>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center p-8 text-gray-400">

                                No orders found.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-6">

            {{ $orders->withQueryString()->links() }}

        </div>

    </div>

</x-app-layout>