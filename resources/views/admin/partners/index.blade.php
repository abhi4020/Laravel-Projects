<x-app-layout>

<div class="max-w-7xl mx-auto px-6 py-8">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-4xl font-bold text-white">
                🚚 Delivery Partners
            </h1>

            <p class="text-gray-300 mt-2">
                Manage all delivery partners
            </p>

        </div>

    </div>

    <form method="GET"
          action="{{ route('admin.partners') }}"
          class="mb-6">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search by phone..."
            class="
            w-full
            px-4 py-3
            rounded-xl
            bg-white/10
            border border-white/20
            text-white
            ">

    </form>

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
                        ID
                    </th>

                    <th class="p-5 text-left">
                        Phone
                    </th>

                    <th class="p-5 text-left">
                        Vehicle
                    </th>

                    <th class="p-5 text-left">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($partners as $partner)

                    <tr class="
                        border-b border-white/10
                        hover:bg-white/5
                        transition-all">

                        <td class="p-5">
                            {{ $partner->id }}
                        </td>

                        <td class="p-5">
                            {{ $partner->phone }}
                        </td>

                        <td class="p-5">
                            {{ $partner->vehicle_type }}
                        </td>

                        <td class="p-5">

                            <span class="
                            px-3 py-1
                            rounded-full
                            bg-green-500/20
                            text-green-300
                            ">

                            {{ ucfirst($partner->status) }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center p-8 text-gray-400">

                            No partners found.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $partners->links() }}

    </div>

</div>

</x-app-layout>