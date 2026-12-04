<div class="hidden sm:flex sm:items-center sm:ms-6">
    @auth
        <nav class="nav-links">
            @guest
                <a href="{{ route('login') }}" class="btn-login">🔐 Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">📝 Register</a>
                @endif
            @else
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.posts.index') }}">📊 Dashboard Admin</a>
                @endif
                <a href="{{ route('profile.edit') }}">👤 {{ Auth::user()->name }}</a>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; cursor: pointer; color: #4a5568; font-weight: 500; padding: 8px 16px; border-radius: 6px; font-size: 16px;">
                        🚪 Logout
                    </button>
                </form>
            @endguest
        </nav>
    @endauth

    @guest
        <a href="{{ route('login') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-800">Login</a>
        <a href="{{ route('register') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-800">Register</a>
    @endguest
</div>
