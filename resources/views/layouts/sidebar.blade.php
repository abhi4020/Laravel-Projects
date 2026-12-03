<div class="fixed left-0 top-0 h-screen w-72
    bg-black/20 backdrop-blur-xl
    border-r border-white/10">

    <div class="p-6">

        <h1 class="text-2xl font-bold text-white">
            🚚 Smart Delivery
        </h1>

    </div>

   <nav class="mt-8 px-4">

    @if(auth()->user()->role === 'admin')

        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center p-4 mb-3 rounded-2xl hover:bg-white/10 transition-all duration-300">
            🏠 Dashboard
        </a>

        <a href="{{ route('orders.index') }}"
           class="flex items-center p-4 mb-3 rounded-2xl hover:bg-white/10 transition-all duration-300">
            📦 Orders
        </a>

    @endif

    @if(auth()->user()->role === 'partner')

        <a href="{{ route('partner.dashboard') }}"
           class="flex items-center p-4 mb-3 rounded-2xl hover:bg-white/10 transition-all duration-300">
            🏠 Dashboard
        </a>

        <a href="{{ route('partner.orders') }}"
           class="flex items-center p-4 mb-3 rounded-2xl hover:bg-white/10 transition-all duration-300">
            📦 My Orders
        </a>

        <a href="{{ route('partner.profile') }}"
           class="flex items-center p-4 mb-3 rounded-2xl hover:bg-white/10 transition-all duration-300">
            👤 Profile
        </a>

        <a href="{{ route('partner.earnings') }}"
           class="flex items-center p-4 mb-3 rounded-2xl hover:bg-white/10 transition-all duration-300">
            💰 Earnings
        </a>

    @endif

</nav>

</div>