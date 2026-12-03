<x-app-layout>

<div class="max-w-4xl mx-auto px-6 py-10">

    <!-- Heading -->
    <div class="mb-8">

        <h1 class="text-4xl font-bold text-white">
            🚚 Assign Delivery Partner
        </h1>

        <p class="text-gray-300 mt-2">
            Select a delivery partner for this order.
        </p>

    </div>

    <!-- Order Details -->
    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-8 shadow-xl">

        <h2 class="text-2xl font-bold text-white mb-6">
            📦 Order Details
        </h2>

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <p class="text-gray-400">
                    Customer Name
                </p>

                <h3 class="text-xl font-bold text-white">
                    {{ $order->customer_name }}
                </h3>

            </div>

            <div>

                <p class="text-gray-400">
                    Phone Number
                </p>

                <h3 class="text-xl font-bold text-white">
                    {{ $order->customer_phone }}
                </h3>

            </div>

            <div class="md:col-span-2">

                <p class="text-gray-400">
                    Delivery Address
                </p>

                <h3 class="text-xl font-bold text-white">
                    {{ $order->delivery_address }}
                </h3>

            </div>

        </div>

    </div>

    <!-- Form -->
    <form
        action="{{ route('orders.assign', $order->id) }}"
        method="POST"
        class="mt-8">

        @csrf

        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-8 shadow-xl">

            <h2 class="text-2xl font-bold text-white mb-6">
                👨‍💼 Select Partner
            </h2>

            <select
                name="delivery_partner_id"
                required
                class="
                w-full
                px-5
                py-4
                rounded-2xl
                bg-gray-900
                border
                border-white/20
                text-white
                focus:ring-2
                focus:ring-indigo-500
                focus:border-indigo-500
                transition-all
                ">

                <option value="">
                    -- Choose Delivery Partner --
                </option>

                @foreach($partners as $partner)

                    <option value="{{ $partner->id }}">

                        {{ $partner->phone }}

                        |

                        {{ ucfirst($partner->vehicle_type) }}

                    </option>

                @endforeach

            </select>

            @error('delivery_partner_id')

                <p class="text-red-400 mt-3">

                    {{ $message }}

                </p>

            @enderror

            <div class="flex gap-4 mt-8">

                <button
                    type="submit"
                    class="
                    flex-1
                    py-4
                    rounded-2xl
                    bg-indigo-600
                    text-white
                    font-bold
                    transition-all
                    duration-300
                    hover:scale-105
                    hover:shadow-[0_0_25px_rgba(99,102,241,0.8)]
                    ">

                    🚚 Assign Partner

                </button>

                <a
                    href="{{ route('orders.index') }}"
                    class="
                    flex-1
                    py-4
                    rounded-2xl
                    bg-gray-700
                    text-center
                    text-white
                    font-bold
                    transition-all
                    duration-300
                    hover:scale-105
                    hover:bg-gray-600
                    ">

                    ← Back

                </a>

            </div>

        </div>

    </form>

</div>

</x-app-layout>