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

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        padding: 25px;
        border-radius: 12px;
        border: 1px solid rgba(212, 175, 55, 0.2);
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.1);
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 25px rgba(212, 175, 55, 0.2);
    }

    .stat-icon {
        font-size: 36px;
        margin-bottom: 15px;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #9ca3af;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Search Box */
    .search-container {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .search-box {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .search-input {
        flex: 1;
        padding: 12px 20px;
        background: #0f0f0f;
        border: 1px solid rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        color: #fff;
        font-size: 14px;
        transition: all 0.3s;
    }

    .search-input:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    .search-input::placeholder {
        color: #6b7280;
    }

    .btn-search {
        padding: 12px 30px;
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

    /* Table */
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

    .thumbnail-img {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(212, 175, 55, 0.2);
        object-fit: cover;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }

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

    .btn-info {
        background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
        color: white;
        box-shadow: 0 2px 10px rgba(113, 128, 150, 0.3);
    }

    .btn-info:hover {
        background: linear-gradient(135deg, #718096 0%, #a0aec0 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(113, 128, 150, 0.5);
        color: white;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: 70px;
        }
        
        .main-content {
            margin-left: 70px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>
                <span>🎣</span>
                <span>Fishing News</span>
            </h2>
            <div class="sidebar-subtitle">Admin Panel</div>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('dashboard') }}" class="menu-item active">
                <span class="menu-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('posts.index') }}" class="menu-item">
                <span class="menu-icon">📰</span>
                <span>Daftar Berita</span>
            </a>
            <a href="{{ route('categories.index') }}" class="menu-item">
                <span class="menu-icon">📁</span>
                <span>Kategori</span>
            </a>
            <a href="{{ route('tags.index') }}" class="menu-item">
                <span class="menu-icon">🏷️</span>
                <span>Tag</span>
            </a>
            <a href="#" class="menu-item">
                <span class="menu-icon">⚙️</span>
                <span>Pengaturan</span>
            </a>
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <span>🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="content-header">
            <h1>
                <span>📊</span>
                Dashboard Admin
            </h1>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📰</div>
                <div class="stat-value">{{ $totalPosts ?? 0 }}</div>
                <div class="stat-label">Total Berita</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📁</div>
                <div class="stat-value">{{ $totalCategories ?? 0 }}</div>
                <div class="stat-label">Total Kategori</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏷️</div>
                <div class="stat-value">{{ $totalTags ?? 0 }}</div>
                <div class="stat-label">Total Tag</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👁️</div>
                <div class="stat-value">{{ $totalViews ?? 0 }}</div>
                <div class="stat-label">Total Views</div>
            </div>
        </div>

        <!-- Search Box -->
        <div class="search-container">
            <form action="{{ route('dashboard') }}" method="GET">
                <div class="search-box">
                    <input 
                        type="text" 
                        name="search" 
                        class="search-input" 
                        placeholder="Cari berita berdasarkan judul, penulis, atau kategori..."
                        value="{{ request('search') }}"
                    >
                    <button type="submit" class="btn-search">
                        🔍 Cari
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent Posts Table -->
        <div class="table-container">
            <h3 style="color: #d4af37; margin-bottom: 20px; font-size: 20px;">
                @if(request('search'))
                    Hasil Pencarian: "{{ request('search') }}"
                @else
                    Berita Terbaru
                @endif
            </h3>
            
            @if($posts->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Views</th>
                        <th>Thumbnail</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                    <tr>
                        <td><strong>{{ $post->title }}</strong></td>
                        <td>{{ $post->author }}</td>
                        <td>{{ $post->category->name ?? '-' }}</td>
                        <td>{{ $post->created_at->format('d M Y') }}</td>
                        <td>{{ $post->views ?? 0 }}</td>
                        <td>
                            @if($post->thumbnail)
                                <img src="{{ asset('storage/'.$post->thumbnail) }}" width="80" height="60" class="thumbnail-img">
                            @else
                                <span style="color: #6b7280;">Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-info btn-sm">👁️ Lihat</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 20px;">
                {{ $posts->links() }}
            </div>
            @else
            <div style="text-align: center; padding: 40px; color: #9ca3af;">
                <p style="font-size: 18px;">Tidak ada berita ditemukan.</p>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection