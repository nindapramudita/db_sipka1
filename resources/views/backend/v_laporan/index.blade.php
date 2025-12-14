@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid py-4">

    <h4 class="mb-3">{{ $judul }}</h4>

    <a href="{{ route('backend.laporan.create') }}" class="btn btn-primary mb-4">+ Tambah Laporan</a>

    <div class="card p-4 shadow">
        

        {{-- ======================= STYLE TABEL ======================= --}}
        <style>
            /* Container tabel */
            .table-scroll {
                max-height: 65vh;
                overflow: auto;
                border-radius: 12px;
                -webkit-overflow-scrolling: touch;
                background: #fff;
            }

            .table-scroll table {
                min-width: 1250px; /* agar scrollbar muncul */
            }

            /* Sticky header: background solid supaya tidak ketutupan */
            .table-fixed thead th {
                position: sticky;
                top: 0;
                background: #ffffff;                     /* FIX: header solid */
                border-bottom: 2px solid #e5e7eb;        /* FIX: garis bawah jelas */
                z-index: 20;                              /* FIX: berada di atas baris */
                padding: 12px 10px;
                font-weight: 600;
            }

            /* Body table */
            .table-fixed td {
                font-size: 14px;
                padding: 10px;
                vertical-align: middle;
            }

            /* Kolom lebar */
            .col-no { width: 50px; white-space: nowrap; }
            .col-nama { width: 160px; white-space: nowrap; }
            .col-hp { width: 160px; white-space: nowrap; }
            .col-lokasi { width: 160px; white-space: nowrap; }
            .col-jenis { width: 220px; white-space: nowrap; } /* diperbaiki */
            .col-deskripsi { width: 380px; }
            .col-bukti { width: 150px; text-align: center; }
            .col-status { width: 120px; text-align: center; }
            .col-aksi { width: 200px; text-align: center; }

            /* Tombol EDIT & HAPUS seperti style awal */
            .btn-edit {
                background: #f6b73c;
                color: #fff;
                font-weight: 600;
                border-radius: 8px;
                padding: 6px 14px;
                border: none;
            }
            .btn-edit:hover { background: #e0a030; }

            .btn-delete {
                background: #ff3b30;
                color: #fff;
                font-weight: 600;
                border-radius: 8px;
                padding: 6px 14px;
                border: none;
            }
            .btn-delete:hover { background: #d92f25; }

            .action-btns {
                display: flex;
                gap: 10px;
                justify-content: center;
            }

            /* Mobile */
            @media (max-width: 768px) {
                .table-scroll table { min-width: 900px; }
                .table-fixed td, .table-fixed th { font-size: 12px; padding: 8px; }
                .col-deskripsi { width: 240px; }
            }
            
        </style>

        

        {{-- ======================= TABEL ======================= --}}
        <div class="table-scroll" id="table-scroll">
            <table class="table table-bordered align-middle table-fixed mb-0">

                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-tanggal">Tanggal</th>
                        <th class="col-nama">Nama</th>
                        <th class="col-hp">Hp</th>
                        <th class="col-lokasi">Lokasi</th>
                        <th class="col-jenis">Jenis Kekerasan</th>
                        <th class="col-deskripsi">Deskripsi</th>
                        <th class="col-bukti">Bukti</th>
                        <th class="col-status">Status</th>
                        <th class="col-aksi">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laporan as $row)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td class="text-muted small">
                            {{ $row->created_at->format('d/m/Y | H:i') }}
                        </td>

                        <td title="{{ $row->nama }}">{{ $row->nama }}</td>

                        <td title="{{ $row->hp ?? '-' }}">
                            {{ $row->hp ?? '-' }}
                        </td>

                        <td title="{{ $row->lokasi }}">{{ $row->lokasi }}</td>
                        <td title="{{ $row->jenis_kekerasan }}">{{ $row->jenis_kekerasan }}</td>

                        <td title="{{ $row->deskripsi ?? $row->deskripsi_singkat }}">
                            {{ $row->deskripsi_singkat }}
                        </td>

                        <td>
                            @php
                                $ext = strtolower(pathinfo($row->upload_bukti ?? '', PATHINFO_EXTENSION));
                            @endphp

                            @if(!empty($row->upload_bukti) && in_array($ext,['jpg','jpeg','png','gif','webp']))
                                <img src="{{ asset('storage/bukti/'.$row->upload_bukti) }}"
                                     width="70"
                                     class="rounded shadow-sm"
                                     style="cursor:pointer;"
                                     onclick="showImage('{{ asset('storage/bukti/'.$row->upload_bukti) }}')">
                            @elseif(!empty($row->upload_bukti) && in_array($ext,['mp4','webm','ogg']))
                                <video width="120" controls>
                                    <source src="{{ asset('storage/bukti/'.$row->upload_bukti) }}" type="video/{{ $ext }}">
                                </video>
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>

                        <td class="text-center">
                        @if($row->status_laporan=='baru')
                            <span class="badge bg-info text-white">BARU</span>
                        @elseif($row->status_laporan=='diproses')
                            <span class="badge bg-warning text-dark">DIPROSES</span>
                        @else
                            <span class="badge bg-success">SELESAI</span>
                        @endif

                        </td>

                        <td>
                            <div class="action-btns">
                                <a href="{{ route('backend.laporan.edit', $row->id) }}" class="btn btn-edit">Edit</a>

                                <form action="{{ route('backend.laporan.destroy', $row->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete">Hapus</button>
                                </form>
                                
                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data laporan.</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- ======================= PAGINATION ======================= --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                @php
                    $totalData = method_exists($laporan,'total') ? $laporan->total() : $laporan->count();
                @endphp
                Menampilkan {{ $totalData }} data
            </div>

            <div>
                @if(method_exists($laporan,'links'))
                    {{ $laporan->links('pagination.single') }}

                @endif
            </div>
            
        </div>

    </div>

</div>

<!-- Modal Preview Gambar (tidak merubah struktur lain) -->
<div id="imgModal" style="
    display:none;
    position:fixed;
    z-index:9999;
    left:0; top:0;
    width:100%; height:100%;
    background:rgba(0,0,0,0.8);
    align-items:center;
    justify-content:center;
">
    <img id="imgPreview" style="max-width:90%; max-height:90%; border-radius:12px; box-shadow:0 0 20px #000;">
</div>

<script>
    function showImage(src) {
        let modal = document.getElementById('imgModal');
        let img = document.getElementById('imgPreview');
        img.src = src;
        modal.style.display = "flex";
    }

    // Klik area gelap untuk menutup modal
    document.getElementById('imgModal').onclick = function() {
        this.style.display = "none";
    }
</script>

@endsection
