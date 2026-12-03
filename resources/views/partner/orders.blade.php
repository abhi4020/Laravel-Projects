<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-white">
            🚚 Assigned Deliveries
        </h1>

        <p class="text-gray-300 mt-2">
            Manage your delivery orders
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
        overflow-hidden
        shadow-xl
    ">

        <table class="w-full text-white">

            <thead>

                <tr class="border-b border-white/10">

                    <th class="p-5 text-left">Customer</th>
                    <th class="p-5 text-left">Phone</th>
                    <th class="p-5 text-left">Address</th>
                    <th class="p-5 text-left">Status</th>
                    <th class="p-5 text-left">Progress</th>
                    <th class="p-5 text-left">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($assignments as $assignment)

                    @php
                        $order = $assignment->order;
                    @endphp

                    <tr class="
                        border-b border-white/10
                        hover:bg-white/5
                        transition-all
                    ">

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

                            @if($order->status == 'assigned')
                                <span class="px-3 py-1 rounded-full bg-blue-500/20 text-blue-300">
                                    Assigned
                                </span>
                            @endif

                            @if($order->status == 'picked')
                                <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-300">
                                    Picked
                                </span>
                            @endif

                            @if($order->status == 'delivered')
                                <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-300">
                                    Delivered
                                </span>
                            @endif

                        </td>

                        <td class="p-5">

                            <div class="w-full bg-gray-700 rounded-full h-3">

                                <div
                                    class="
                                    h-3 rounded-full

                                    @if($order->status == 'assigned')
                                        bg-blue-500
                                    @endif

                                    @if($order->status == 'picked')
                                        bg-purple-500
                                    @endif

                                    @if($order->status == 'delivered')
                                        bg-green-500
                                    @endif
                                    "
                                    style="
                                    width:
                                    @if($order->status == 'assigned')
                                        25%
                                    @endif

                                    @if($order->status == 'picked')
                                        75%
                                    @endif

                                    @if($order->status == 'delivered')
                                        100%
                                    @endif
                                    ">
                                </div>

                            </div>

                        </td>

                        <td class="p-5">

                            <div class="flex gap-3">

                                @if($order->status == 'assigned')

                                    <form method="POST"
                                          action="{{ route('partner.order.picked', $order->id) }}">

                                        @csrf

                                        <button
                                            class="
                                            px-4 py-2
                                            rounded-lg
                                            bg-purple-600
                                            text-white
                                            hover:scale-105
                                            transition-all
                                            ">

                                            Pick Order

                                        </button>

                                    </form>

                                @endif

                                @if($order->status == 'picked')

                                    <form method="POST"
                                          action="{{ route('partner.order.delivered', $order->id) }}">

                                        @csrf

                                        <button
                                            class="
                                            px-4 py-2
                                            rounded-lg
                                            bg-green-600
                                            text-white
                                            hover:scale-105
                                            transition-all
                                            hover:shadow-[0_0_15px_rgba(34,197,94,0.8)]
                                            ">

                                            Mark Delivered

                                        </button>

                                    </form>

                                @endif

                                @if($order->status == 'delivered')

                                    <span class="
                                        px-4 py-2
                                        rounded-lg
                                        bg-green-500/20
                                        text-green-300
                                    ">
                                        Completed
                                    </span>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center p-8 text-gray-400">

                            No assigned orders found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>