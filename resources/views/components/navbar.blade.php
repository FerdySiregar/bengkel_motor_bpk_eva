<nav class="bg-slate-900 text-white shadow-md">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="{{ route('home') }}" class="font-bold text-lg tracking-wide">
            🔧 MITRA MOTOR <span class="text-xs font-normal text-amber-400">ENDE</span>
        </a>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('home') }}" class="hover:text-amber-400">Beranda</a>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-amber-400 font-semibold">Dashboard Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 px-3 py-1 rounded text-xs font-semibold">
                        Logout ({{ auth()->user()->name }})
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="bg-amber-500 text-slate-900 font-bold px-3 py-1.5 rounded text-xs">
                    Login Staf / Admin
                </a>
            @endauth
        </div>
    </div>
</nav>
