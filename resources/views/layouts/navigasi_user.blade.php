<nav style="background:white; border-bottom:1px solid #e5e7eb; padding:15px 40px; display:flex; justify-content:space-between; align-items:center;">

    <!-- KIRI -->
    <div style="display:flex; align-items:center; gap:35px;">

        <!-- Logo -->
        <span style="font-size:20px; font-weight:bold; color:#ec4899;">
            🎬 user
        </span>

        <!-- Menu -->
        <a href="{{ route('admin.dashboard') }}" style="font-weight:500;">
            Dashboard
        </a>

        <a href="{{ route('admin.tripod.index') }}" style="font-weight:500;">
            Data Tripod
        </a>

    

    </div>


    <!-- KANAN -->
    <div style="display:flex; align-items:center; gap:20px;">

        <!-- Nama User -->
        <span style="color:#374151; font-weight:500;">
            👤 {{ Auth::user()->name }}
        </span>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                style="background:#ef4444; color:white; padding:8px 14px; border-radius:6px;">
                Logout
            </button>
        </form>

    </div>

</nav>