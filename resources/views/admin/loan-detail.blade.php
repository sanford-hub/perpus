@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Detail Peminjaman</h1>
            <p class="subtitle">Informasi lengkap peminjaman buku</p>
        </div>
        <a href="{{ route('admin.loan-history.index') }}" class="btn">Kembali ke Histori</a>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Loan Information -->
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Informasi Peminjaman</h2>
            
            <div style="margin-bottom: 1.5rem;">
                <p class="card-label">Peminjam</p>
                <p style="margin: 0; font-size: 1.1rem; font-weight: 600;">{{ $loan->user->name }}</p>
                <p style="margin: 0.5rem 0 0; color: var(--text-secondary);">{{ $loan->user->email }}</p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <p class="card-label">Tanggal Peminjaman</p>
                <p style="margin: 0; font-weight: 600;">{{ $loan->borrowed_at->format('d M Y H:i') }}</p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <p class="card-label">Batas Pengembalian</p>
                <p style="margin: 0; font-weight: 600;">{{ $loan->due_date->format('d M Y') }}</p>
                @if($loan->isOverdue() && !$loan->returned_at)
                    <span style="margin-top: 0.5rem; display: inline-block; padding: 0.4rem 0.8rem; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 6px; font-size: 0.85rem; border: 1px solid rgba(239, 68, 68, 0.2);">
                        ⚠ Terlambat {{ $loan->due_date->diffInDays(now()) }} hari
                    </span>
                @endif
            </div>

            @if($loan->returned_at)
                <div style="margin-bottom: 1.5rem;">
                    <p class="card-label">Tanggal Pengembalian</p>
                    <p style="margin: 0; font-weight: 600;">{{ $loan->returned_at->format('d M Y H:i') }}</p>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <p class="card-label">Lama Peminjaman</p>
                    <p style="margin: 0; font-weight: 600;">{{ $loan->borrowed_at->diffInDays($loan->returned_at) }} hari</p>
                </div>

                <div>
                    <p class="card-label">Status Pengembalian</p>
                    @if($loan->isOverdue())
                        <span style="padding: 0.5rem 1rem; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 6px; border: 1px solid rgba(239, 68, 68, 0.2);">
                            Dikembalikan Terlambat
                        </span>
                    @else
                        <span style="padding: 0.5rem 1rem; background: rgba(16, 185, 129, 0.1); color: var(--success); border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.2);">
                            Dikembalikan Tepat Waktu
                        </span>
                    @endif
                </div>
            @else
                <div>
                    <p class="card-label">Status</p>
                    <span style="padding: 0.5rem 1rem; background: rgba(59, 130, 246, 0.1); color: var(--brand); border-radius: 6px; border: 1px solid rgba(59, 130, 246, 0.2);">
                        Masih Dipinjam
                    </span>
                </div>
            @endif
        </div>

        <!-- Book Information -->
        <div class="card">
            <h2 style="margin-bottom: 1.5rem;">Informasi Buku</h2>
            
            <div style="margin-bottom: 1.5rem;">
                <p class="card-label">Judul</p>
                <p style="margin: 0; font-size: 1.1rem; font-weight: 600;">{{ $loan->book->title }}</p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <p class="card-label">Penulis</p>
                <p style="margin: 0; font-weight: 600;">{{ $loan->book->author ?? '-' }}</p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <p class="card-label">Deskripsi</p>
                <p style="margin: 0; color: var(--text-secondary);">{{ $loan->book->description ?? 'Tidak ada deskripsi' }}</p>
            </div>

            @if($loan->book->cover_image)
                <div style="margin-top: 1.5rem;">
                    <p class="card-label">Sampul Buku</p>
                    <img src="{{ $loan->book->getCoverUrl() }}" alt="{{ $loan->book->title }}" style="max-width: 200px; border-radius: 6px; margin-top: 0.5rem;">
                </div>
            @endif
        </div>
    </div>
@endsection
