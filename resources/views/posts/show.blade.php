<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Wildlife Monitor</title>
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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: rgba(212, 175, 55, 0.1);
            color: #d4af37;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .back-link:hover {
            background: rgba(212, 175, 55, 0.2);
            transform: translateX(-5px);
        }

        /* Container */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 30px 80px;
        }

        /* Article Header */
        .article-header {
            margin-bottom: 30px;
        }

        .article-category {
            display: inline-block;
            padding: 8px 16px;
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .article-title {
            font-size: 42px;
            line-height: 1.3;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .article-meta {
            display: flex;
            gap: 30px;
            color: #9ca3af;
            font-size: 16px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(212, 175, 55, 0.2);
        }

        .article-meta span {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Featured Image */
        .featured-image {
            width: 100%;
            max-height: 500px;
            object-fit: cover;
            border-radius: 12px;
            margin: 30px 0;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        /* Article Content */
        .article-content {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212, 175, 55, 0.2);
            line-height: 1.8;
            font-size: 18px;
            color: #e0e0e0;
        }

        .article-content p {
            margin-bottom: 20px;
        }

        .article-content h2 {
            color: #d4af37;
            font-size: 28px;
            margin: 30px 0 15px;
        }

        .article-content h3 {
            color: #d4af37;
            font-size: 24px;
            margin: 25px 0 12px;
        }

        .article-content ul, .article-content ol {
            margin: 15px 0 15px 30px;
        }

        .article-content li {
            margin-bottom: 10px;
        }

        .article-content img {
            max-width: 100%;
            border-radius: 8px;
            margin: 20px 0;
        }

        .article-content blockquote {
            border-left: 4px solid #d4af37;
            padding: 15px 20px;
            margin: 20px 0;
            background: rgba(212, 175, 55, 0.1);
            font-style: italic;
            color: #9ca3af;
        }

        /* Tags Section - IMPROVED */
        .tags-section {
            margin-top: 40px;
            padding: 30px;
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            border-radius: 12px;
            border: 1px solid rgba(212, 175, 55, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .tags-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(212, 175, 55, 0.2);
        }

        .tags-icon {
            font-size: 24px;
        }

        .tags-title {
            color: #d4af37;
            font-size: 20px;
            font-weight: 600;
        }

        .tags-list {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .tag-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.15) 0%, rgba(212, 175, 55, 0.08) 100%);
            color: #d4af37;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 500;
            border: 2px solid rgba(212, 175, 55, 0.3);
            transition: all 0.3s;
            cursor: pointer;
        }

        .tag-item:hover {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.3) 0%, rgba(212, 175, 55, 0.15) 100%);
            border-color: #d4af37;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        .tag-emoji {
            font-size: 16px;
        }

        .no-tags {
            color: #9ca3af;
            font-size: 14px;
            text-align: center;
            padding: 20px;
        }

        /* Related Posts */
        .related-section {
            margin-top: 60px;
        }

        .related-title {
            font-size: 32px;
            color: #d4af37;
            margin-bottom: 30px;
            text-align: center;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .related-card {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            border-radius: 12px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid rgba(212, 175, 55, 0.2);
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(212, 175, 55, 0.3);
            border-color: rgba(212, 175, 55, 0.5);
        }

        .related-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .related-placeholder {
            width: 100%;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3a3a3a 0%, #2a2a2a 100%);
            font-size: 40px;
            color: #d4af37;
        }

        .related-content {
            padding: 16px;
        }

        .related-card-title {
            font-size: 16px;
            color: #fff;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .related-date {
            font-size: 13px;
            color: #9ca3af;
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
            .article-title {
                font-size: 28px;
            }

            .article-content {
                padding: 24px;
                font-size: 16px;
            }

            .header-top {
                flex-direction: column;
                gap: 15px;
            }

            .related-grid {
                grid-template-columns: 1fr;
            }

            .article-meta {
                flex-wrap: wrap;
                gap: 15px;
            }

            .tags-section {
                padding: 20px;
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
            
            <a href="{{ route('home') }}" class="back-link">
                ← Kembali ke Beranda
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container">
        <!-- Article Header -->
        <article class="article-header">
            @if($post->category)
                <span class="article-category">{{ $post->category->name }}</span>
            @endif

            <h1 class="article-title">{{ $post->title }}</h1>

            <div class="article-meta">
                <span>👤 {{ $post->author }}</span>
                <span>📅 {{ $post->created_at->format('d F Y') }}</span>
                <span>🕒 {{ $post->created_at->diffForHumans() }}</span>
            </div>
        </article>

        <!-- Featured Image -->
        @if($post->thumbnail)
            <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="{{ $post->title }}" class="featured-image">
        @endif

        <!-- Article Content -->
        <div class="article-content">
            {!! nl2br(e($post->content)) !!}
        </div>

        <!-- Tags Section - IMPROVED -->
        <div class="tags-section">
            <div class="tags-header">
                <span class="tags-icon">🏷️</span>
                <h3 class="tags-title">Tags Berita</h3>
            </div>
            
            @if($post->tags && $post->tags->count() > 0)
                <div class="tags-list">
                    @foreach($post->tags as $tag)
                        <span class="tag-item">
                            <span class="tag-emoji">🔖</span>
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="no-tags">Tidak ada tags untuk berita ini</p>
            @endif
        </div>

        <!-- Related Posts -->
        @if(isset($relatedPosts) && $relatedPosts->count() > 0)
            <div class="related-section">
                <h2 class="related-title">📰 Berita Terkait</h2>
                <div class="related-grid">
                    @foreach($relatedPosts as $related)
                        <div class="related-card" onclick="window.location='{{ route('posts.show', $related->id) }}'">
                            @if($related->thumbnail)
                                <img src="{{ asset('storage/'.$related->thumbnail) }}" alt="{{ $related->title }}" class="related-image">
                            @else
                                <div class="related-placeholder">💻</div>
                            @endif
                            <div class="related-content">
                                <h3 class="related-card-title">{{ Str::limit($related->title, 60) }}</h3>
                                <span class="related-date">📅 {{ $related->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Wildlife Monitor - Berita Seputar Fauna. All rights reserved. 💻</p>
    </footer>
</body>
</html>