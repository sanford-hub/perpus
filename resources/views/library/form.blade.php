@extends('layouts.app')

@section('content')
    @php $isEdit = $book->exists; @endphp

    <div style="margin-bottom: 2rem;">
        <h1>{{ $isEdit ? 'Edit Buku' : 'Tambah Buku Baru' }}</h1>
        <p class="subtitle">{{ $isEdit ? 'Perbarui informasi buku di koleksi' : 'Tambahkan buku baru ke perpustakaan digital' }}</p>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ $isEdit ? route('books.update', $book) : route('books.store') }}" enctype="multipart/form-data">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="form-group">
                <label class="form-label" for="title">Judul Buku</label>
                <input id="title" type="text" name="title" value="{{ old('title', $book->title) }}" required class="input @error('title') error @enderror" placeholder="Masukkan judul buku">
                @error('title')
                    <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="author">Nama Penulis</label>
                <input id="author" type="text" name="author" value="{{ old('author', $book->author) }}" required class="input @error('author') error @enderror" placeholder="Masukkan nama penulis">
                @error('author')
                    <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Deskripsi Buku</label>
                <textarea id="description" name="description" rows="5" class="textarea @error('description') error @enderror" placeholder="Tulis deskripsi tentang buku...">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                @enderror
                <small style="color: var(--text-secondary); margin-top: 0.5rem; display: block;">Maksimal 1000 karakter</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="cover_image">Cover Buku</label>
                @if($isEdit && $book->cover_image)
                    <div style="margin-bottom: 1rem;">
                        <p style="margin: 0 0 0.75rem; color: var(--text-secondary); font-size: 0.85rem;">Cover saat ini:</p>
                        <img src="{{ $book->getCoverUrl() }}" alt="{{ $book->title }}" style="width: 100%; max-width: 120px; border-radius: 6px; border: 1px solid var(--surface);">
                    </div>
                @endif
                <input id="cover_image" type="file" name="cover_image" accept="image/*" class="input @error('cover_image') error @enderror">
                @error('cover_image')
                    <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                @enderror
                <small style="color: var(--text-secondary); margin-top: 0.5rem; display: block;">JPG, PNG, GIF (Max 2MB). Rasio ideal 3:4</small>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Buku' }}
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
