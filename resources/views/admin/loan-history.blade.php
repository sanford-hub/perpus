@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Histori Peminjaman Buku</h1>
            <p class="subtitle">Pantau semua peminjaman dan pengembalian buku</p>
        </div>
        <a href="{{ route('books.index') }}" class="btn">Kembali ke Katalog</a>
    </div>

    <!-- Filter Section -->
    <div class="card" style="margin-bottom: 2rem; padding: 1.5rem;">
        <form method="GET" action="{{ route('admin.loan-history.index') }}" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1rem;">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">Status</label>
                <select name="status" style="width: 100%; padding: 0.75rem; border-radius: 6px; border: 1px solid var(--surface); background: var(--bg); color: var(--text);">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                    <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">Peminjam</label>
                <select name="user" style="width: 100%; padding: 0.75rem; border-radius: 6px; border: 1px solid var(--surface); background: var(--bg); color: var(--text);">
                    <option value="">Semua Peminjam</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.9rem;">Cari</label>
                <input type="text" name="search" placeholder="Nama peminjam atau judul buku..." value="{{ request('search') }}" style="width: 100%; padding: 0.75rem; border-radius: 6px; border: 1px solid var(--surface); background: var(--bg); color: var(--text);">
            </div>
            <div style="display: flex; align-items: flex-end; gap: 0.5rem;">
                <button type="submit" class="btn" style="white-space: nowrap;">Cari</button>
                <a href="{{ route('admin.loan-history.index') }}" class="btn" style="background: var(--surface); color: var(--text);">Reset</a>
            </div>
        </form>
    </div>

    <!-- Statistics -->
    <div class="cards" style="margin-bottom: 2rem;">
        <div class="card" style="text-align: center;">
            <div class="card-label">Total Peminjaman</div>
            <div class="card-value">{{ $totalLoans }}</div>
        </div>
        <div class="card" style="text-align: center;">
            <div class="card-label">Sedang Dipinjam</div>
            <div class="card-value" style="color: var(--brand);">{{ $activeLoans }}</div>
        </div>
        <div class="card" style="text-align: center;">
            <div class="card-label">Terlambat</div>
            <div class="card-value" style="color: var(--danger);">{{ $overdueLoans }}</div>
        </div>
    </div>

    <!-- Loans Table -->
    @if($loans->count() > 0)
        <div class="card table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans as $loan)
                        <tr>
                            <td>
                                <strong>{{ $loan->user->name }}</strong><br>
                                <span style="color: var(--text-secondary); font-size: 0.9rem;">{{ $loan->user->email }}</span>
                            </td>
                            <td>{{ $loan->book->title }}</td>
                            <td>{{ $loan->book->author ?? '-' }}</td>
                            <td>{{ optional($loan->borrowed_at)->format('d M Y') ?? '-' }}</td>
                            <td>{{ optional($loan->due_date)->format('d M Y') ?? '-' }}</td>
                            <td>{{ optional($loan->returned_at)->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if($loan->returned_at)
                                    <span style="padding: 0.4rem 0.8rem; background: rgba(16, 185, 129, 0.1); color: var(--success); border-radius: 6px; font-size: 0.9rem; border: 1px solid rgba(16, 185, 129, 0.2);">
                                        ✓ Dikembalikan
                                    </span>
                                @elseif($loan->isOverdue())
                                    <span style="padding: 0.4rem 0.8rem; background: rgba(239, 68, 68, 0.1); color: var(--danger); border-radius: 6px; font-size: 0.9rem; border: 1px solid rgba(239, 68, 68, 0.2);">
                                        ⚠ Terlambat
                                    </span>
                                @else
                                    <span style="padding: 0.4rem 0.8rem; background: rgba(59, 130, 246, 0.1); color: var(--brand); border-radius: 6px; font-size: 0.9rem; border: 1px solid rgba(59, 130, 246, 0.2);">
                                        ↻ Aktif
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.loan-history.show', $loan) }}" class="btn" style="background: var(--surface); color: var(--text);">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($loans->hasPages())
            <div style="margin-top: 2rem; display: flex; justify-content: center; gap: 0.5rem;">
                @if($loans->onFirstPage())
                    <span class="btn" style="background: var(--surface); color: var(--text-secondary); cursor: not-allowed;">← Sebelumnya</span>
                @else
                    <a href="{{ $loans->previousPageUrl() }}" class="btn">← Sebelumnya</a>
                @endif

                @foreach($loans->getUrlRange(1, $loans->lastPage()) as $page => $url)
                    @if($page == $loans->currentPage())
                        <span class="btn" style="background: var(--brand); color: white;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="btn" style="background: var(--surface);">{{ $page }}</a>
                    @endif
                @endforeach

                @if($loans->hasMorePages())
                    <a href="{{ $loans->nextPageUrl() }}" class="btn">Selanjutnya →</a>
                @else
                    <span class="btn" style="background: var(--surface); color: var(--text-secondary); cursor: not-allowed;">Selanjutnya →</span>
                @endif
            </div>
        @endif
    @else
        <div class="card" style="text-align: center; padding: 2rem;">
            <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;">Tidak ada data peminjaman</h3>
            <p class="subtitle">Belum ada data peminjaman sesuai filter yang dipilih.</p>
        </div>
    @endif
@endsection
