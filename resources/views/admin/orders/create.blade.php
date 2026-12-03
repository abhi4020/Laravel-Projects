<x-app-layout>

<div class="max-w-6xl mx-auto px-6 py-8">

    <div class="mb-8">

        <h1 class="text-4xl font-bold text-white">
            📦 Create New Order
        </h1>

        <p class="text-gray-300 mt-2">
            Fill customer details and select the delivery location on the map.
        </p>

    </div>

    <div class="
        bg-white/10
        backdrop-blur-lg
        border border-white/20
        rounded-3xl
        p-8
        shadow-xl">

        <form method="POST"
              action="{{ route('orders.store') }}">

            @csrf

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Customer Name -->

                <div>

                    <label class="block text-white mb-2">
                        Customer Name
                    </label>

                    <input
                        type="text"
                        name="customer_name"
                        required
                        class="
                        w-full
                        rounded-xl
                        bg-white/10
                        border border-white/20
                        px-4 py-3
                        text-white
                        focus:ring-2
                        focus:ring-indigo-500">

                </div>

                <!-- Phone -->

                <div>

                    <label class="block text-white mb-2">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        name="customer_phone"
                        required
                        class="
                        w-full
                        rounded-xl
                        bg-white/10
                        border border-white/20
                        px-4 py-3
                        text-white
                        focus:ring-2
                        focus:ring-indigo-500">

                </div>

            </div>

            <!-- Address -->

            <div class="mt-6">

                <label class="block text-white mb-2">
                    Delivery Address
                </label>

                <textarea
                    name="delivery_address"
                    rows="4"
                    required
                    class="
                    w-full
                    rounded-xl
                    bg-white/10
                    border border-white/20
                    px-4 py-3
                    text-white
                    focus:ring-2
                    focus:ring-indigo-500"></textarea>

            </div>

            <!-- Map -->

            <div class="mt-8">

                <label class="block text-white mb-3">
                    📍 Select Customer Location
                </label>

                <div
                    id="map"
                    class="rounded-2xl border border-white/20"
                    style="height:450px;">
                </div>

            </div>

            <!-- Hidden Coordinates -->

            <input
                type="hidden"
                id="latitude"
                name="latitude">

            <input
                type="hidden"
                id="longitude"
                name="longitude">

            <!-- Preview -->

            <div class="grid md:grid-cols-2 gap-6 mt-6">

                <div>

                    <label class="text-white">
                        Latitude
                    </label>

                    <input
                        id="lat_preview"
                        readonly
                        class="
                        mt-2
                        w-full
                        rounded-xl
                        bg-gray-900
                        border border-gray-700
                        text-white
                        px-4 py-3">

                </div>

                <div>

                    <label class="text-white">
                        Longitude
                    </label>

                    <input
                        id="lng_preview"
                        readonly
                        class="
                        mt-2
                        w-full
                        rounded-xl
                        bg-gray-900
                        border border-gray-700
                        text-white
                        px-4 py-3">

                </div>

            </div>

            <button
                class="
                mt-8
                px-8
                py-3
                rounded-xl
                bg-indigo-600
                text-white
                font-semibold
                transition-all
                duration-300
                hover:scale-105
                hover:shadow-[0_0_20px_rgba(99,102,241,0.8)]
                ">

                🚀 Create Order

            </button>

        </form>

    </div>

</div>

<!-- Leaflet CSS -->

<link
rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<!-- Leaflet JS -->

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>

const map = L.map('map').setView([19.2183,72.9781],13);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:'© OpenStreetMap'
}).addTo(map);

let marker;

map.on('click',function(e){

    if(marker){

        map.removeLayer(marker);

    }

    marker=L.marker(e.latlng).addTo(map);

    document.getElementById('latitude').value=e.latlng.lat;

    document.getElementById('longitude').value=e.latlng.lng;

    document.getElementById('lat_preview').value=e.latlng.lat;

    document.getElementById('lng_preview').value=e.latlng.lng;

});

</script>

</x-app-layout>