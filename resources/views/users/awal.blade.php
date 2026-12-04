<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fishing News - Portal Berita Memancing Indonesia</title>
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
            color: #fff;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            border-bottom: 2px solid rgba(212, 175, 55, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        .header-top {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 28px;
            font-weight: 700;
            text-decoration: none;
            background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .logo-icon {
            font-size: 40px;
        }

        .auth-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-auth {
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-login {
            background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(113, 128, 150, 0.3);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #718096 0%, #a0aec0 100%);
            transform: translateY(-2px);
        }

        .btn-dashboard {
            background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
            color: #000;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-dashboard:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
        }

        .btn-logout {
            background: linear-gradient(135deg, #8b0000 0%, #dc143c 100%);
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #a00000 0%, #ff1744 100%);
        }

        /* Category Navigation */
        .category-nav {
            background: rgba(42, 42, 42, 0.95);
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            overflow-x: auto;
        }

        .category-nav::-webkit-scrollbar {
            height: 4px;
        }

        .category-nav::-webkit-scrollbar-thumb {
            background: #d4af37;
            border-radius: 4px;
        }

        .category-list {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            gap: 8px;
        }

        .category-item {
            padding: 15px 24px;
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .category-item:hover {
            color: #d4af37;
            background: rgba(212, 175, 55, 0.1);
        }

        .category-item.active {
            color: #d4af37;
            border-bottom-color: #d4af37;
            background: rgba(212, 175, 55, 0.15);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            padding: 60px 30px;
            text-align: center;
            margin: 30px auto;
            max-width: 1400px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero p {
            font-size: 18px;
            color: #9ca3af;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 30px 80px;
        }

        /* Filter Info */
        .filter-info {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            padding: 20px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-info h2 {
            color: #d4af37;
            font-size: 24px;
        }

        .filter-info .reset-link {
            color: #9ca3af;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            background: rgba(212, 175, 55, 0.1);
            transition: all 0.3s;
        }

        .filter-info .reset-link:hover {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
        }

        /* Grid Berita */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 30px;
        }

        .news-card {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s;
            cursor: pointer;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.3);
            border-color: rgba(212, 175, 55, 0.5);
        }

        .news-image {
            width: 100%;
            height: 240px;
            object-fit: cover;
            background: linear-gradient(135deg, #3a3a3a 0%, #2a2a2a 100%);
        }

        .news-placeholder {
            width: 100%;
            height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            background: linear-gradient(135deg, #3a3a3a 0%, #2a2a2a 100%);
            color: #d4af37;
        }

        .news-content {
            padding: 24px;
        }

        .news-category {
            display: inline-block;
            padding: 6px 12px;
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .news-title {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .news-meta {
            display: flex;
            gap: 20px;
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .news-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .news-excerpt {
            color: #9ca3af;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .btn-read {
            display: inline-block;
            background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
            color: #000;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-read:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 10px 16px;
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            color: #9ca3af;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            transition: all 0.3s;
        }

        .pagination a:hover {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            border-color: #d4af37;
        }

        .pagination .active span {
            background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
            color: #000;
            font-weight: 600;
        }

        .pagination .disabled span {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .empty-state-icon {
            font-size: 100px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h2 {
            font-size: 28px;
            color: #d4af37;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: #9ca3af;
            font-size: 16px;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
            padding: 40px 30px;
            text-align: center;
            margin-top: 60px;
            border-top: 2px solid rgba(212, 175, 55, 0.3);
        }

        .footer p {
            color: #9ca3af;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .news-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 32px;
            }

            .header-top {
                flex-direction: column;
                gap: 15px;
            }

            .category-list {
                padding: 0 15px;
            }

            .filter-info {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-top">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-icon">💻</span>
                <span>Wildlife Monitor</span>
            </a>
            
            <div class="auth-links">
                @guest
                    <a href="{{ route('login') }}" class="btn-auth btn-login"> Login Admin</a>
                @else
                    <a href="{{ route('posts.index') }}" class="btn-auth btn-dashboard"> Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-auth btn-logout"> Logout</button>
                    </form>
                @endguest
            </div>
        </div>

        <!-- Category Navigation -->
        <nav class="category-nav">
            <div class="category-list">
                <a href="{{ route('home') }}" class="category-item {{ !request('category') ? 'active' : '' }}">
                     Semua Berita
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('home', ['category' => $cat->slug]) }}" 
                       class="category-item {{ request('category') == $cat->slug ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <div class="hero">
        <h1>
            Berita Seputar Fauna
        </h1>
        <p>Dapatkan informasi terbaru seputar dunia fauna, evolusi fauna, dan berita terkini tentang populasi fauna</p>
        
        <!-- Search Bar -->
        <form action="{{ route('home') }}" method="GET" style="margin-top: 30px; max-width: 600px; margin-left: auto; margin-right: auto;">
            <div style="display: flex; gap: 10px;">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="🔍 Cari berita..." 
                    value="{{ request('search') }}"
                    style="flex: 1; padding: 14px 20px; border-radius: 10px; border: 2px solid rgba(212, 175, 55, 0.3); background: rgba(255, 255, 255, 0.95); font-size: 16px; color: #000; transition: all 0.3s;"
                    onfocus="this.style.borderColor='#d4af37'; this.style.boxShadow='0 0 0 3px rgba(212, 175, 55, 0.1)'"
                    onblur="this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.style.boxShadow='none'"
                />
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <button 
                    type="submit" 
                    style="padding: 14px 30px; background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%); color: #000; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);"
                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(212, 175, 55, 0.5)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(212, 175, 55, 0.3)'"
                >
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- Main Content -->
    <div class="container">
        @if(request('category') || request('search'))
            <div class="filter-info">
                <h2>
                    @if(request('search'))
                        🔍 Hasil Pencarian: "{{ request('search') }}"
                        @if(request('category'))
                            @php
                                $currentCategory = $categories->firstWhere('slug', request('category'));
                            @endphp
                            @if($currentCategory)
                                di kategori {{ $currentCategory->name }}
                            @endif
                        @endif
                    @elseif(request('category'))
                        @php
                            $currentCategory = $categories->firstWhere('slug', request('category'));
                        @endphp
                        📁 Kategori: {{ $currentCategory ? $currentCategory->name : 'Tidak Ditemukan' }}
                    @endif
                </h2>
                <a href="{{ route('home') }}" class="reset-link">✖ Reset Filter</a>
            </div>
        @endif

        @if($posts->count() > 0)
            <div class="news-grid">
                @foreach($posts as $post)
                <div class="news-card" onclick="window.location='{{ route('posts.show', $post->id) }}'">
                    @if($post->thumbnail)
                        <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="{{ $post->title }}" class="news-image">
                    @else
                        <div class="news-placeholder">💻</div>
                    @endif
                    
                    <div class="news-content">
                        @if($post->category)
                            <span class="news-category">{{ $post->category->name }}</span>
                        @endif

                        <h2 class="news-title">{{ $post->title }}</h2>
                        
                        <div class="news-meta">
                            <span>👤 {{ $post->author }}</span>
                            <span>📅 {{ $post->created_at->format('d M Y') }}</span>
                        </div>

                        <p class="news-excerpt">
                            {{ Str::limit(strip_tags($post->content), 150) }}
                        </p>

                        <a href="{{ route('posts.show', $post->id) }}" class="btn-read" onclick="event.stopPropagation()">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($posts->hasPages())
            <div class="pagination">
                {{-- Previous Page Link --}}
                @if ($posts->onFirstPage())
                    <span class="disabled"><span>‹ Previous</span></span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" rel="prev">‹ Previous</a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                    @if ($page == $posts->currentPage())
                        <span class="active"><span>{{ $page }}</span></span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" rel="next">Next ›</a>
                @else
                    <span class="disabled"><span>Next ›</span></span>
                @endif
            </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-state-icon">🎣</div>
                <h2>Tidak Ada Hasil</h2>
                <p>
                    @if(request('search'))
                        Tidak ditemukan berita dengan kata kunci "{{ request('search') }}".
                        @if(request('category'))
                            @php
                                $currentCategory = $categories->firstWhere('slug', request('category'));
                            @endphp
                            @if($currentCategory)
                                di kategori {{ $currentCategory->name }}.
                            @endif
                        @endif
                        <br>Coba kata kunci lain atau <a href="{{ route('home') }}" style="color: #d4af37; text-decoration: underline;">lihat semua berita</a>.
                    @elseif(request('category'))
                        Belum ada berita untuk kategori ini. Silakan pilih kategori lain atau lihat semua berita.
                    @else
                        Saat ini belum ada berita yang tersedia. Silakan kembali lagi nanti!
                    @endif
                </p>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Wildlife Monitor - Berita Seputar Fauna. All rights reserved. 💻</p>
    </footer>
</body>
</html>