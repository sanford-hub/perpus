@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 2rem;">
        <h1>Buku Saya</h1>
        <p class="subtitle">Kelola peminjaman buku Anda</p>
    </div>

    @php
        $activeLoanSum = $loans->filter(function ($loan) {
            return $loan->returned_at === null;
        })->count();
    @endphp

    <div class="cards" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <div class="card-label">Sedang Dipinjam</div>
            <div class="card-value">{{ $activeLoanSum }}</div>
        </div>
        <div class="card" style="text-align: center;">
            <div class="card-label">Sudah Dikembalikan</div>
            <div class="card-value">{{ $loans->whereNotNull('returned_at')->count() }}</div>
        </div>
    </div>

    @php
        $activeLoans = $loans->filter(function ($loan) {
            return $loan->returned_at === null;
        })->sortByDesc('borrowed_at');
    @endphp

    <div style="margin-bottom: 3rem;">
        <h2>Peminjaman Aktif</h2>
        
        @if($activeLoans->isEmpty())
            <div class="card" style="text-align: center; padding: 2rem;">
                <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;">Belum ada peminjaman aktif</h3>
                <p class="subtitle" style="margin-bottom: 1rem;">Anda belum meminjam buku. Kunjungi katalog untuk memulai.</p>
                <a href="{{ route('books.index') }}" class="btn">Jelajahi Katalog</a>
            </div>
        @else
            <div style="display: grid; gap: 1rem;">
                @foreach($activeLoans as $loan)
                    <div class="card" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1.5rem; align-items: center; padding: 1.5rem;">
                        <div>
                            <p class="card-label">Judul Buku</p>
                            <p style="margin: 0; font-weight: 600;">{{ $loan->book->title }}</p>
                            <p style="margin: 0.5rem 0 0; color: var(--text-secondary); font-size: 0.9rem;">{{ $loan->book->author ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="card-label">Tanggal Pinjam</p>
                            <p style="margin: 0; font-weight: 600;">{{ optional($loan->borrowed_at)->format('d M Y') ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="card-label">Batas Pengembalian</p>
                            <p style="margin: 0; font-weight: 600;">{{ optional($loan->due_date)->format('d M Y') ?? '-' }}</p>
                            @if($loan->isOverdue())
                                <span style="margin-top: 0.5rem; display: inline-block; padding: 0.4rem 0.8rem; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 6px; font-size: 0.8rem; border: 1px solid rgba(239, 68, 68, 0.2);">Terlambat</span>
                            @else
                                <span style="margin-top: 0.5rem; display: inline-block; padding: 0.4rem 0.8rem; background: rgba(16, 185, 129, 0.1); color: var(--success); border-radius: 6px; font-size: 0.8rem; border: 1px solid rgba(16, 185, 129, 0.2);">Aktif</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('loans.return', $loan) }}">
                            @csrf
                            <button type="submit" class="btn" style="white-space: nowrap;">Kembalikan</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @php
        $returnedLoans = $loans->filter(function ($loan) {
            return $loan->returned_at !== null;
        })->sortByDesc('returned_at');
    @endphp

    @if(!$returnedLoans->isEmpty())
        <div>
            <h2>Riwayat Pengembalian</h2>
            <div class="card table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($returnedLoans as $loan)
                            <tr>
                                <td>
                                    <strong>{{ $loan->book->title }}</strong>
                                </td>
                                <td>{{ $loan->book->author ?? '-' }}</td>
                                <td>{{ optional($loan->borrowed_at)->format('d M Y') ?? '-' }}</td>
                                <td>{{ optional($loan->returned_at)->format('d M Y') ?? '-' }}</td>
                                <td>
                                    @if($loan->isOverdue())
                                        <span style="padding: 0.4rem 0.8rem; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 6px; font-size: 0.8rem; border: 1px solid rgba(239, 68, 68, 0.2); display: inline-block;">Terlambat</span>
                                    @else
                                        <span style="padding: 0.4rem 0.8rem; background: rgba(16, 185, 129, 0.1); color: var(--success); border-radius: 6px; font-size: 0.8rem; border: 1px solid rgba(16, 185, 129, 0.2); display: inline-block;">Tepat Waktu</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <style>
        @media (max-width: 900px) {
            div[style*="grid-template-columns: 1fr 1fr 1fr"] {
                grid-template-columns: 1fr !important;
                gap: 1rem !important;
            }
        }
    </style>
@endsection
