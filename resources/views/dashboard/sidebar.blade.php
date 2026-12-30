<aside class="sidebar">
    <h4><i class="fa-solid fa-leaf"></i> AGRI POS</h4>

    

    {{-- DASHBOARD --}}
    @if (auth()->user()->role === 'owner' || auth()->user()->role === 'admin')
    <small class="text-white-50">MENU UTAMA</small>
        <a href="{{ route(auth()->user()->role === 'owner' ? 'owner.dashboard' : 'admin.dashboard') }}"
            class="{{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house me-2"></i> Dashboard
        </a>
    @endif

    {{-- MENU OWNER --}}
    @if (auth()->user()->role === 'owner')
        <small class="text-white-50 d-block mt-4 mb-2">
            MANAJEMEN
        </small>

        <a href="{{ route('owner.branches.index') }}"
            class="{{ request()->routeIs('owner.branches.*') ? 'active' : '' }}">
            <i class="fa-solid fa-store me-2"></i> Cabang
        </a>

        <a href="{{ route('owner.employee.index') }}"
            class="{{ request()->routeIs('owner.employee.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users me-2"></i> Karyawan
        </a>

        <a href="{{ route('owner.categories.index') }}"
            class="{{ request()->routeIs('owner.categories.*') ? 'active' : '' }}">
            <i class="fa-solid fa-tags me-2"></i> Kategori Produk
        </a>

        <a href="{{ route('owner.products.index') }}"
            class="{{ request()->routeIs('owner.products.*') ? 'active' : '' }}">
            <i class="fa-solid fa-box me-2"></i> Produk
        </a>

        <a href="{{ route('owner.stocks.index') }}"
            class="{{ request()->routeIs('owner.stocks.*') ? 'active' : '' }}">
            <i class="fa-solid fa-dolly me-2"></i> Stok
        </a>

        <a href="{{ route('owner.purchases.index') }}"
            class="{{ request()->routeIs('owner.purchases.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cart-shopping me-2"></i> Pembelian
        </a>
        <a href="{{ route('cashier.index') }}" class="{{ request()->routeIs('cashier.index*') ? 'active' : '' }}">
            <i class="fa-solid fa-cash-register me-2"></i> Kasir
        </a>

        <a href="{{ route('cashier.receivables') }}"
            class="{{ request()->routeIs('cashier.receivables*') ? 'active' : '' }}">
            <i class="fa-solid fa-wallet me-2"></i> Piutang
        </a>

        <small class="text-white-50 d-block mt-4 mb-2">
            SISTEM
        </small>

        <a href="{{ route('cashier.transactions.index') }}"
            class="{{ request()->routeIs('cashier.transactions.*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Transaksi
        </a>

        <a href="#">
            <i class="fa-solid fa-database me-2"></i> Data & Backup
        </a>

        {{-- MENU ADMIN --}}
    @elseif(auth()->user()->role === 'admin')
        <small class="text-white-50 d-block mt-4 mb-2">
            OPERASIONAL
        </small>

        <a href="{{ route('cashier.index') }}" class="{{ request()->routeIs('cashier.index.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cash-register me-2"></i> Kasir
        </a>

        <a href="{{ route('owner.products.index') }}"
            class="{{ request()->routeIs('owner.products.*') ? 'active' : '' }}">
            <i class="fa-solid fa-box me-2"></i> Produk
        </a>

        <a href="{{ route('owner.stocks.index') }}"
            class="{{ request()->routeIs('owner.stocks.*') ? 'active' : '' }}">
            <i class="fa-solid fa-dolly me-2"></i> Stok
        </a>

        <a href="{{ route('owner.purchases.index') }}"
            class="{{ request()->routeIs('owner.purchases.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cart-shopping me-2"></i> Pembelian
        </a>

        <a href="{{ route('cashier.receivables') }}"
            class="{{ request()->routeIs('cashier.receivables*') ? 'active' : '' }}">
            <i class="fa-solid fa-wallet me-2"></i> Piutang
        </a>

        <a href="{{ route('cashier.transactions.index') }}"
            class="{{ request()->routeIs('cashier.transactions.*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Transaksi
        </a>

        {{-- MENU KASIR --}}
    @elseif(auth()->user()->role === 'kasir')
        <small class="text-white-50 d-block mt-4 mb-2">
            TRANSAKSI
        </small>

        <a href="{{ route('cashier.index') }}" class="{{ request()->routeIs('cashier.index.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cash-register me-2"></i> Kasir
        </a>

        <a href="{{ route('cashier.receivables') }}"
            class="{{ request()->routeIs('cashier.receivables*') ? 'active' : '' }}">
            <i class="fa-solid fa-wallet me-2"></i> Piutang
        </a>

        <a href="{{ route('cashier.transactions.index') }}"
            class="{{ request()->routeIs('cashier.transactions.*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Transaksi
        </a>
    @endif

</aside>
