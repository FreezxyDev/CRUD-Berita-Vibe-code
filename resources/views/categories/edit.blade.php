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

    .subtitle {
        margin-top: 8px;
        color: #9ca3af;
        font-size: 14px;
    }

    /* Form Container */
    .form-container {
        background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(212, 175, 55, 0.1);
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        color: #d4af37;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.95);
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        font-size: 15px;
        transition: all 0.3s;
        color: #000;
    }

    .form-input:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        background: #ffffff;
    }

    .error-message {
        color: #ff6b6b;
        font-size: 13px;
        margin-top: 6px;
        display: block;
    }

    .info-box {
        background: rgba(212, 175, 55, 0.1);
        border-left: 4px solid #d4af37;
        padding: 12px 16px;
        border-radius: 6px;
        margin-bottom: 20px;
        color: #9ca3af;
        font-size: 13px;
    }

    /* Buttons */
    .btn-container {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 25px;
    }

    .btn {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        color: #000;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #f4e5b8 0%, #d4af37 50%, #f4e5b8 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(113, 128, 150, 0.3);
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #718096 0%, #a0aec0 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(113, 128, 150, 0.5);
        text-decoration: none;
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
            <a href="{{ route('categories.index') }}" class="menu-item active">
                <span>Kategori</span>
            </a>    
            <a 
            href="{{ route('tags.index') }}" class="menu-item ">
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
                Edit Kategori
            </h1>
            <div class="subtitle">Mengedit: <strong style="color: #d4af37;">{{ $category->name }}</strong></div>
        </div>

        <div class="form-container">
            <div class="info-box">
                📌 Slug akan otomatis diperbarui berdasarkan nama kategori yang baru
            </div>

            <form method="POST" action="{{ route('categories.update', $category) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input" 
                        value="{{ old('name', $category->name) }}" 
                        required 
                        autofocus
                        placeholder="Masukkan nama kategori"
                    />
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="btn-container">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                        ← Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        💾 Perbarui Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection