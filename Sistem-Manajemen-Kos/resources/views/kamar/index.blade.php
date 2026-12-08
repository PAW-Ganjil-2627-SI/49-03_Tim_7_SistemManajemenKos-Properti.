@extends('layouts.public')
@section('title', 'Kamar Kos')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Daftar Kamar</h3>
        <div class="text-secondary">Tipe, ukuran, harga sewa, dan fasilitas kamar kos.</div>
    </div>
    <a href="{{ route('kamar.detail') }}" class="btn btn-brand">
        <i class="bi bi-card-list me-1"></i> Selengkapnya
    </a>
</div>

<div class="card-clean">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama Kamar</th>
                    <th>Tipe</th>
                    <th>Ukuran</th>
                    <th>Harga / Bulan</th>
                    <th>Fasilitas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kamar as $k)
                    <tr>
                        <td class="fw-semibold">{{ $k->nama_kamar }}</td>
                        <td><span class="pill">{{ $k->tipe }}</span></td>
                        <td>{{ $k->ukuran }}</td>
                        <td>{{ $k->harga_rupiah }}</td>
                        <td>{{ $k->fasilitas }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">Belum ada data kamar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
