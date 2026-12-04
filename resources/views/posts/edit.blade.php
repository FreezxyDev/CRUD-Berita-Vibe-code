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
        color: #fff;
    }

    .container-form {
        max-width: 900px;
        margin: 0 auto;
        padding: 30px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 20px;
        background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
        border-radius: 12px;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .header h1 {
        font-size: 32px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-back {
        padding: 10px 20px;
        background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(113, 128, 150, 0.3);
        color: white;
    }

    .form-card {
        background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
        padding: 40px;
        border-radius: 12px;
        border: 1px solid rgba(212, 175, 55, 0.2);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #d4af37;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group input[type="text"],
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        color: #fff;
        font-size: 15px;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    .form-group textarea {
        min-height: 200px;
        resize: vertical;
        font-family: inherit;
    }

    .form-group input[type="file"] {
        width: 100%;
        padding: 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px dashed rgba(212, 175, 55, 0.3);
        border-radius: 8px;
        color: #9ca3af;
        cursor: pointer;
        transition: all 0.3s;
    }

    .form-group input[type="file"]:hover {
        border-color: #d4af37;
        background: rgba(212, 175, 55, 0.05);
    }

    .current-thumbnail {
        margin-top: 10px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .current-thumbnail p {
        color: #9ca3af;
        margin-bottom: 10px;
        font-size: 13px;
    }

    .thumbnail-preview {
        max-width: 300px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid rgba(212, 175, 55, 0.3);
    }

    .thumbnail-preview img {
        width: 100%;
        height: auto;
        display: block;
    }

    .image-preview {
        margin-top: 15px;
        max-width: 300px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid rgba(212, 175, 55, 0.3);
        display: none;
    }

    .image-preview img {
        width: 100%;
        height: auto;
        display: block;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 30px;
    }

    .btn {
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        font-size: 15px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-submit {
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        color: #000;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
    }

    .btn-cancel {
        background: linear-gradient(135deg, #4a5568 0%, #718096 100%);
        color: white;
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #718096 0%, #a0aec0 100%);
        color: white;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background: rgba(220, 38, 38, 0.2);
        border: 1px solid rgba(220, 38, 38, 0.5);
        color: #fca5a5;
    }

    .alert-danger ul {
        margin-top: 10px;
        padding-left: 20px;
    }

    .required {
        color: #ef4444;
    }

    select option {
        background: #1a1a1a;
        color: #fff;
    }

    .helper-text {
        color: #9ca3af;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    /* Tags Styling */
    .tags-container {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 8px;
        border: 2px solid rgba(212, 175, 55, 0.2);
        min-height: 60px;
    }

    .tag-checkbox {
        display: inline-block;
        cursor: pointer;
        user-select: none;
    }

    .tag-checkbox input[type="checkbox"] {
        display: none;
    }

    .tag-label {
        display: inline-block;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.05);
        border: 2px solid rgba(212, 175, 55, 0.3);
        border-radius: 20px;
        color: #9ca3af;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .tag-checkbox input[type="checkbox"]:checked + .tag-label {
        background: linear-gradient(135deg, #d4af37 0%, #f4e5b8 50%, #d4af37 100%);
        color: #000;
        border-color: #d4af37;
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .tag-label:hover {
        border-color: #d4af37;
        background: rgba(212, 175, 55, 0.1);
        transform: translateY(-2px);
    }
</style>

<div class="container-form">
    <div class="header">
        <h1>✏️ Edit Berita</h1>
        <a href="{{ route('posts.index') }}" class="btn-back">← Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>⚠️ Terdapat kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">
        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Judul Berita <span class="required">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required placeholder="Masukkan judul berita...">
                <small class="helper-text">Judul yang menarik akan meningkatkan engagement pembaca</small>
            </div>

            <div class="form-group">
                <label for="category_id">Kategori <span class="required">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @if(isset($categories) && $categories->count())
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    @else
                        <option disabled>Tidak ada kategori tersedia</option>
                    @endif
                </select>
            </div>

            <div class="form-group">
                <label>Thumbnail Saat Ini</label>
                <div class="current-thumbnail">
                    @if($post->thumbnail)
                        <p>📷 Gambar yang sedang digunakan:</p>
                        <div class="thumbnail-preview">
                            <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="Current Thumbnail">
                        </div>
                    @else
                        <p style="color: #9ca3af;">📭 Belum ada thumbnail yang diupload</p>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label for="thumbnail">Ganti Thumbnail (Opsional)</label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*" onchange="previewNewImage(event)">
                <small class="helper-text">Format: JPG, PNG (Max 2MB) - Kosongkan jika tidak ingin mengubah</small>
                <div class="image-preview" id="imagePreview">
                    <img src="" alt="Preview" id="previewImg">
                </div>
            </div>

            <div class="form-group">
                <label for="content">Konten Berita <span class="required">*</span></label>
                <textarea id="content" name="content" required placeholder="Tulis konten berita di sini...">{{ old('content', $post->content) }}</textarea>
                <small class="helper-text">Tulis konten yang informatif dan mudah dipahami</small>
            </div>

            <div class="form-group">
                <label>Tags (Opsional)</label>
                <div class="tags-container">
                    @if(isset($tags) && $tags->count())
                        @php
                            $postTagIds = $post->tags->pluck('id')->toArray();
                        @endphp
                        @foreach($tags as $tag)
                            <label class="tag-checkbox">
                                <input 
                                    type="checkbox" 
                                    name="tags[]" 
                                    value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', $postTagIds)) ? 'checked' : '' }}
                                >
                                <span class="tag-label">🏷️ {{ $tag->name }}</span>
                            </label>
                        @endforeach
                    @else
                        <p style="color: #9ca3af; font-size: 14px; margin: 0;">
                            Belum ada tag tersedia. 
                            <a href="{{ route('tags.create') }}" style="color: #d4af37; text-decoration: underline;">Buat tag baru</a>
                        </p>
                    @endif
                </div>
                <small class="helper-text">Pilih beberapa tag yang relevan untuk memudahkan pencarian</small>
            </div>

            <div class="form-actions">
                <a href="{{ route('posts.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit">💾 Update Berita</button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewNewImage(event) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    }
</script>
@endsection