<x-app-layout>

    <div class="max-w-7xl mx-auto px-6 py-8">

        <!-- Welcome Section -->
        <div class="mb-8">

            <h1 class="text-4xl font-bold text-white">
                Welcome Back,
                {{ auth()->user()->name }}
            </h1>

            <p class="text-gray-300 mt-2">
                Here's what's happening today.
            </p>

        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(99,102,241,0.8)]">
                <p class="text-gray-300">📦 Total Orders</p>
                <h2 class="text-5xl font-bold mt-2">{{ $totalOrders }}</h2>
            </div>

            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(34,197,94,0.8)]">
                <p class="text-gray-300">✅ Delivered Orders</p>
                <h2 class="text-5xl font-bold mt-2">{{ $deliveredOrders }}</h2>
            </div>

            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(249,115,22,0.8)]">
                <p class="text-gray-300">⏳ Pending Orders</p>
                <h2 class="text-5xl font-bold mt-2">{{ $pendingOrders }}</h2>
            </div>

            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(168,85,247,0.8)]">
                <p class="text-gray-300">🚚 Assigned Orders</p>
                <h2 class="text-5xl font-bold mt-2">{{ $assignedOrders }}</h2>
            </div>

            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(14,165,233,0.8)]">
                <p class="text-gray-300">👨‍💼 Delivery Partners</p>
                <h2 class="text-5xl font-bold mt-2">{{ $totalPartners }}</h2>
            </div>

            <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 transition-all duration-300 hover:scale-105 hover:shadow-[0_0_30px_rgba(236,72,153,0.8)]">
                <p class="text-gray-300">💰 Total Earnings</p>
                <h2 class="text-5xl font-bold mt-2">
                    ₹{{ $totalEarnings }}
                </h2>
            </div>

        </div>

        <!-- Quick Actions -->
        <div class="grid md:grid-cols-3 gap-4 mt-8">

            <a href="{{ route('orders.create') }}"
               class="p-5 rounded-2xl bg-indigo-600 text-center font-semibold hover:scale-105 transition-all duration-300 hover:shadow-[0_0_20px_rgba(99,102,241,0.8)]">

                ➕ Create Order

            </a>

            <a href="{{ route('orders.index') }}"
               class="p-5 rounded-2xl bg-green-600 text-center font-semibold hover:scale-105 transition-all duration-300 hover:shadow-[0_0_20px_rgba(34,197,94,0.8)]">

                📦 View Orders

            </a>

            <a href="{{ route('admin.dashboard') }}"
               class="p-5 rounded-2xl bg-purple-600 text-center font-semibold hover:scale-105 transition-all duration-300 hover:shadow-[0_0_20px_rgba(168,85,247,0.8)]">

                📊 Analytics

            </a>

        </div>

        <!-- Chart Section -->
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 mt-8">

            <h2 class="text-2xl font-bold mb-4 text-white">
                📈 Order Statistics
            </h2>

            <canvas id="ordersChart"></canvas>

        </div>

<!-- Live Delivery Map -->

<div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 mt-8">

    <h2 class="text-2xl font-bold text-white mb-4">
        🌍 Live Delivery Map
    </h2>

    <div id="deliveryMap"
         class="rounded-2xl border border-white/20"
         style="height:500px;">
    </div>

</div>




        <!-- Recent Activity -->
        <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-3xl p-6 mt-8">

            <h2 class="text-2xl font-bold mb-4 text-white">
                🔥 Recent Activity
            </h2>

            <div class="space-y-4">

                <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                    📦 Total Orders Created:
                    <span class="font-bold">{{ $totalOrders }}</span>
                </div>

                <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                    🚚 Delivered Orders:
                    <span class="font-bold">{{ $deliveredOrders }}</span>
                </div>

                <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                    💰 Earnings Paid:
                    <span class="font-bold">₹{{ $totalEarnings }}</span>
                </div>

            </div>

        </div>

    </div>

<link rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css">

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('ordersChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Pending', 'Assigned', 'Delivered'],
                datasets: [{
                    label: 'Orders',

                    data: [
                        {{ $chartData['pending'] }},
                        {{ $chartData['assigned'] }},
                        {{ $chartData['delivered'] }}
                    ],

                    backgroundColor: [
                        'rgba(249,115,22,0.7)',
                        'rgba(59,130,246,0.7)',
                        'rgba(34,197,94,0.7)'
                    ],

                    borderColor: [
                        'rgb(249,115,22)',
                        'rgb(59,130,246)',
                        'rgb(34,197,94)'
                    ],

                    borderWidth: 2,
                    borderRadius: 10
                }]
            },

            options: {

                responsive: true,

                plugins: {

                    legend: {

                        labels: {
                            color: 'white'
                        }

                    }

                },

                scales: {

                    y: {

                        ticks: {
                            color: 'white'
                        }

                    },

                    x: {

                        ticks: {
                            color: 'white'
                        }

                    }

                }

            }
        });
    </script>

    <script>

const deliveryMap = L.map('deliveryMap').setView([19.2183,72.9781],12);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(deliveryMap);


// =====================
// Orders
// =====================

@foreach($orders as $order)

L.marker([
    {{ $order->latitude }},
    {{ $order->longitude }}
])

.addTo(deliveryMap)

.bindPopup(`
<b>📦 Order</b><br>

Customer :
{{ $order->customer_name }}

<br>

Status :
{{ ucfirst($order->status) }}

`);

@endforeach


// =====================
// Delivery Partners
// =====================

@foreach($partners as $partner)

L.circleMarker([
    {{ $partner->current_latitude }},
    {{ $partner->current_longitude }}
],{

radius:10,

color:'blue',

fillColor:'cyan',

fillOpacity:1

})

.addTo(deliveryMap)

.bindPopup(`
<b>🚚 Partner</b><br>

Phone :

{{ $partner->phone }}

<br>

Vehicle :

{{ $partner->vehicle_type }}

`);

@endforeach

</script>

</x-app-layout>