<nav class="bg-white shadow-sm mb-6">
    <div class="w-full px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-8">
            <span class="font-bold text-lg text-blue-600 tracking-wide flex items-center gap-1">
                <span class="material-icons" aria-hidden="true">photo_camera</span>
                {{ config('app.name') }}
            </span>

            <div class="flex gap-5 text-sm font-medium">
                <a href="{{ route('cameras.index') }}"
                   class="flex items-center gap-1 transition {{ request()->routeIs('cameras.*') ? 'text-blue-500 border-b-2 border-blue-500 pb-1' : 'text-gray-500 hover:text-blue-500' }}">
                    <span class="material-icons text-base" aria-hidden="true">inventory_2</span>
                    Kamera
                </a>
                <a href="{{ route('transactions.index') }}"
                   class="flex items-center gap-1 transition {{ request()->routeIs('transactions.*') ? 'text-blue-500 border-b-2 border-blue-500 pb-1' : 'text-gray-500 hover:text-blue-500' }}">
                    <span class="material-icons text-base" aria-hidden="true">receipt_long</span>
                    Transaksi
                </a>
            </div>
        </div>

        <div class="flex items-center gap-4 text-sm">
            <span class="text-gray-500">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="text-gray-500 hover:text-red-500 font-medium flex items-center gap-1 transition">
                    <span class="material-icons text-base" aria-hidden="true">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
