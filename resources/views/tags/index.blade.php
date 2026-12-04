@extends('layouts.app')
@section('content')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 100%);
        min-height: 100vh;
    }

    .admin-wrapper {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar Styling */
    .sidebar {
        width: 260px;
        background: linear-gradient(180deg, #1a1a1a 0%, #0a0a0a 100%);
        color: white;
        padding: 0;
        box-shadow: 4px 0 20px rgba(212, 175, 55, 0.15);
        position: fixed;
        height: 100vh;
        overflow-y: auto;
        border-right: 1px solid rgba(212, 175, 55, 0.2);
    }

    .sidebar-header {
        padding: 30px 20px;
        background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        text-align: center;
    }

    .sidebar-header h2 {
        font-size: 24px;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .fishing-icon {
        font-size: 32px;
    }

    .sidebar-subtitle {
        font-size: 12px;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar-menu {
        padding: 20px 0;
    }

    .menu-item {
        padding: 15px 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #9ca3af;
        text-decoration: none;
        transition: all 0.3s;
        border-left: 4px solid transparent;
    }

    .menu-item:hover {
        background: linear-gradient(90deg, rgba(212, 175, 55, 0.1) 0%, transparent 100%);
        border-left-color: #d4af37;
        color: #d4af37;
    }

    .menu-item.active {
        background: linear-gradient(90deg, rgba(212, 175, 55, 0.15) 0%, transparent 100%);
        border-left-color: #d4af37;
        color: #d4af37;
        font-weight: 600;
    }

    .menu-icon {
        font-size: 20px;
        width: 24px;
    }

    .logout-section {
        position: absolute;
        bottom: 0;
        width: 100%;
        padding: 20px;
        background: linear-gradient(180deg, transparent 0%, #0a0a0a 100%);
        border-top: 2px solid rgba(212, 175, 55, 0.2);
    }

    .btn-logout {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #8b0000 0%, #dc143c 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(220, 20, 60, 0.3);
    }

    .btn-logout:hover {
        background: linear-gradient(135deg, #a00000 0%, #ff1744 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 20, 60, 0.5);
    }

    /* Main Content */
    .main-content {
        margin-left: 260px;
        flex: 1;
        padding: 30px;
        background: #0f0f0f;
        min-height: 100vh;
    }

    .content-header {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        padding: 25px 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.15);
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .content-header h1 {
        font-size: 28px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .btn-primary {
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        color: #000;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #f4e5b8 0%, #d4af37 50%, #f4e5b8 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
        color: #000;
        text-decoration: none;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: 500;
    }

    .alert-success {
        background: linear-gradient(135deg, rgba(212, 175, 55, 0.2) 0%, rgba(212, 175, 55, 0.1) 100%);
        color: #d4af37;
        border-left: 4px solid #d4af37;
    }

    /* Search Container */
    .search-container {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .search-wrapper {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
        color: #000;
    }

    .search-input:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        background: #ffffff;
    }

    .btn-search {
        padding: 12px 24px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        color: #000;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-search:hover {
        background: linear-gradient(135deg, #f4e5b8 0%, #d4af37 50%, #f4e5b8 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
    }

    .btn-reset {
        padding: 12px 24px;
        background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(113, 128, 150, 0.3);
    }

    .btn-reset:hover {
        background: linear-gradient(135deg, #718096 0%, #a0aec0 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(113, 128, 150, 0.5);
        text-decoration: none;
    }

    /* Table Styling */
    .table-container {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.1);
        overflow-x: auto;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .table thead {
        background: linear-gradient(135deg, #2a2a2a 0%, #3a3a3a 100%);
    }

    .table th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        color: #d4af37;
        border: none;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table th:first-child {
        border-top-left-radius: 8px;
    }

    .table th:last-child {
        border-top-right-radius: 8px;
    }

    .table td {
        padding: 16px;
        border-bottom: 1px solid rgba(156, 163, 175, 0.2);
        color: #000000;
    }

    .table tbody tr {
        transition: all 0.3s;
        background: rgba(255, 255, 255, 0.95);
    }

    .table tbody tr:hover {
        background: linear-gradient(90deg, rgba(212, 175, 55, 0.2) 0%, rgba(255, 255, 255, 0.95) 100%);
        transform: scale(1.01);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Action Buttons */
    .btn-sm {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        margin-right: 5px;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
    }

    .btn-warning {
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 100%);
        color: #000;
        box-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
    }

    .btn-warning:hover {
        background: linear-gradient(135deg, #f4e5b8 0%, #d4af37 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.5);
        color: #000;
    }

    .btn-danger {
        background: linear-gradient(135deg, #8b0000 0%, #dc143c 100%);
        color: white;
        box-shadow: 0 2px 10px rgba(220, 20, 60, 0.3);
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #a00000 0%, #ff1744 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220, 20, 60, 0.5);
    }

    /* Pagination */
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    /* Fishing Theme Decorations */
    .fishing-decoration {
        position: fixed;
        opacity: 0.05;
        pointer-events: none;
        z-index: 0;
        filter: grayscale(100%);
    }

    .fish-1 {
        bottom: 20px;
        right: 20px;
        font-size: 100px;
        animation: swim 10s infinite;
    }

    .fish-2 {
        top: 100px;
        right: 100px;
        font-size: 60px;
        animation: swim 15s infinite reverse;
    }

    @keyframes swim {
        0%, 100% { transform: translateX(0) rotate(0deg); }
        50% { transform: translateX(30px) rotate(5deg); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: 70px;
        }
        
        .main-content {
            margin-left: 70px;
        }
        
        .sidebar-header h2 span:not(.fishing-icon),
        .sidebar-subtitle,
        .menu-item span {
            display: none;
        }
        
        .menu-item {
            justify-content: center;
        }
        
        .logout-section {
            padding: 10px;
        }
        
        .btn-logout span {
            display: none;
        }
    }
</style>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>
                <span>Wildlife Monitor</span>
            </h2>
            <div class="sidebar-subtitle">Admin Panel</div>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('posts.index') }}" class="menu-item">
                <span>Daftar Berita</span>
            </a>   
            <a href="{{ route('categories.index') }}" class="menu-item">
                <span>Kategori</span>
            </a>
            <a href="{{ route('tags.index') }}" class="menu-item active">
            <span>Tag</span>
            </a>    
 
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Decorations -->
        <div class="fishing-decoration fish-1">🐟</div>
        <div class="fishing-decoration fish-2">🐠</div>

        <div class="content-header">
            <h1>
                Manajemen Tag
            </h1>
            <a href="{{ route('tags.create') }}" class="btn btn-primary">
                <span>➕</span>
                Tambah Tag
            </a>
        </div>

        <!-- Search Bar -->
        <div class="search-container">
            <form action="{{ route('tags.index') }}" method="GET">
                <div class="search-wrapper">
                    <input 
                        type="text" 
                        name="search" 
                        class="search-input" 
                        placeholder="🔍 Cari tag..." 
                        value="{{ request('search') }}"
                    />
                    <button type="submit" class="btn-search">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('tags.index') }}" class="btn-reset">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Tag</th>
                        <th>Slug</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tags as $tag)
                    <tr>
                        <td><strong>{{ $tag->id }}</strong></td>
                        <td>{{ $tag->name }}</td>
                        <td><span style="color: #6b7280;">{{ $tag->slug }}</span></td>
                        <td>
                            <a href="{{ route('tags.edit', $tag) }}" class="btn btn-warning btn-sm"> Edit</a>
                            <form action="{{ route('tags.destroy', $tag) }}" method="POST" style="display:inline;">
                                @csrf 
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus tag: {{ $tag->name }}?')">
                                     Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: #6b7280;">
                            @if(request('search'))
                                Tidak ada tag yang cocok dengan pencarian "{{ request('search') }}"
                            @else
                                Belum ada tag. Tambahkan tag pertama Anda!
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">
                {{ $tags->links() }}
            </div>
        </div>
    </div>
</div>

@endsection