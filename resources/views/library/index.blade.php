@extends('layouts.app')

@section('content')
    <div>
        <h1>Selamat datang, {{ auth()->user()->name }}</h1>
        <p class="subtitle">Jelajahi dan kelola koleksi buku perpustakaan digital</p>
    </div>

    <div class="cards">
        <div class="card" style="text-align: center;">
            <div class="card-label">Total Buku</div>
            <div class="card-value">{{ $books->count() }}</div>
        </div>
        <div class="card" style="text-align: center;">
            <div class="card-label">Status</div>
            <div class="card-value" style="font-size: 1.25rem;">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Member' }}</div>
        </div>
        @if(!auth()->user()->isAdmin())
            <div class="card" style="text-align: center;">
                <div class="card-label">Sedang Dipinjam</div>
                <div class="card-value">{{ auth()->user()->loans()->whereNull('returned_at')->count() }}</div>
            </div>
        @endif
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h2>Koleksi Buku</h2>
            <p class="subtitle">{{ $books->count() }} buku tersedia</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            @if(!auth()->user()->isAdmin())
                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Buku Saya</a>
            @endif
            @if(auth()->user()->isAdmin())
                <a href="{{ route('books.create') }}" class="btn">Tambah Buku</a>
            @endif
        </div>
    </div>

    @if($books->isEmpty())
        <div class="card" style="text-align: center; padding: 3rem;">
            <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;">Belum ada buku</h3>
            <p class="subtitle">Mulai dengan menambahkan buku baru ke koleksi</p>
        </div>
    @else
        <div class="grid">
            @foreach($books as $book)
                <div class="card" style="display: flex; flex-direction: column; overflow: hidden; padding: 0;">
                    <div style="position: relative; overflow: hidden; border-radius: 8px 8px 0 0; aspect-ratio: 3/4; flex-shrink: 0; background: var(--surface);">
                        <img src="{{ $book->getCoverUrl() }}" alt="{{ $book->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        <div style="position: absolute; inset: 0; background: rgba(0, 0, 0, 0.8); transition: opacity 0.2s ease; display: flex; align-items: flex-end; padding: 1rem; opacity: 0;" class="book-overlay">
                            <div style="width: 100%; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                @if(!auth()->user()->isAdmin())
                                    @php
                                        $userHasLoaned = auth()->user()->loans()->where('book_id', $book->id)->whereNull('returned_at')->exists();
                                    @endphp
                                    @if($userHasLoaned)
                                        <span style="display: block; text-align: center; padding: 0.6rem; background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 6px; width: 100%; font-size: 0.8rem;">Sudah dipinjam</span>
                                    @else
                                        <form method="POST" action="{{ route('loans.borrow', $book) }}" style="width: 100%;">
                                            @csrf
                                            <button type="submit" class="btn" style="width: 100%; padding: 0.6rem 0.5rem; font-size: 0.8rem;">Pinjam</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <div style="padding: 1rem; flex-grow: 1; display: flex; flex-direction: column;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                            <div style="flex-grow: 1;">
                                <h3 style="margin: 0 0 0.5rem; font-size: 0.95rem; font-weight: 600; line-height: 1.3;">{{ $book->title }}</h3>
                                <p style="margin: 0; color: var(--text-secondary); font-size: 0.85rem;">{{ $book->author }}</p>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <div style="display: flex; gap: 0.3rem; flex-shrink: 0;">
                                    <a href="{{ route('books.edit', $book) }}" class="btn" style="padding: 0.4rem 0.6rem; font-size: 0.7rem; white-space: nowrap;">Edit</a>
                                    <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn" style="padding: 0.4rem 0.6rem; font-size: 0.7rem; background: var(--danger); white-space: nowrap;">Hapus</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <style>
        .book-overlay {
            background: rgba(0, 0, 0, 0.8);
        }
        .card:hover .book-overlay {
            opacity: 1 !important;
        }
        @media (max-width: 640px) {
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 1rem;
            }
        }
    </style>
@endsection
