@extends('admin.layouts.app')
@section('title', 'Detail Dosen')

@push('styles')
<style>
    /* === WRAPPER UTAMA === */
    .detail-dosen-wrapper {
        max-width: 100%;
    }

    /* === CARD === */
    .card {
        background: #ffffff;
        border-radius: 1.2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        padding: 2.5rem;
        margin-bottom: 2rem;
        border: none;
    }

    /* === BACK LINK === */
    .back-link {
        text-decoration: none;
        color: #2563eb;
        font-weight: 600;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.2s ease;
        padding: 0.5rem 0;
    }

    .back-link:hover {
        color: #1d4ed8;
        transform: translateX(-4px);
    }

    .back-link i {
        font-size: 1rem;
    }

    /* === DIVIDER === */
    .divider {
        height: 1px;
        background: #e5e7eb;
        margin: 1.5rem 0;
    }

    /* === SECTION TITLE === */
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        letter-spacing: -0.02em;
    }

    .section-title i {
        color: #2563eb;
        margin-right: 0.5rem;
    }

    /* === PROFILE INFO === */
    .profile-info {
        font-size: 0.95rem;
        line-height: 2;
    }

    .profile-info p {
        margin-bottom: 0.75rem;
        color: #334155;
    }

    .profile-info strong {
        color: #1e293b;
        font-weight: 600;
        display: inline-block;
        min-width: 150px;
    }

    /* === TAB NAVIGATION === */
    .tab-navigation {
        display: flex;
        flex-wrap: wrap;
        border-bottom: 2px solid #e5e7eb;
        margin-bottom: 2rem;
        gap: 0.5rem;
    }

    .tab-button {
        padding: 1rem 1.5rem;
        cursor: pointer;
        border: none;
        background: transparent;
        font-size: 0.95rem;
        font-weight: 600;
        color: #64748b;
        border-bottom: 3px solid transparent;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .tab-button:hover {
        color: #2563eb;
        background: linear-gradient(180deg, transparent 0%, #f8fafc 100%);
    }

    .tab-button.active {
        color: #2563eb;
        border-bottom: 3px solid #2563eb;
        background: linear-gradient(180deg, transparent 0%, #f8fafc 100%);
    }

    .tab-button i {
        font-size: 1rem;
    }

    /* === TAB CONTENT === */
    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: translateY(10px);
        }
        to { 
            opacity: 1; 
            transform: translateY(0);
        }
    }

    /* === CONTENT TITLE === */
    .content-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        letter-spacing: -0.01em;
    }

    /* === TABLE === */
    .table-wrapper {
        overflow-x: auto;
        border-radius: 0.5rem;
        border: 1px solid #e5e7eb;
        margin-top: 1rem;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        min-width: 500px;
    }

    .table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .table thead th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #475569;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e5e7eb;
    }

    .table tbody tr {
        border-bottom: 1px solid #e5e7eb;
        transition: background 0.2s ease;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .table tbody tr:last-child {
        border-bottom: none;
    }

    .table tbody td {
        padding: 1rem;
        color: #334155;
        font-size: 0.95rem;
    }

    .table tbody td strong {
        color: #1e293b;
        font-weight: 600;
    }

    /* === BUTTON LINK === */
    .btn-link {
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #fff;
        font-size: 0.875rem;
        font-weight: 600;
        border-radius: 0.4rem;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        box-shadow: 0 2px 8px rgba(37,99,235,0.2);
    }

    .btn-link:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37,99,235,0.3);
    }

    .btn-link i {
        font-size: 0.875rem;
    }

    /* === PKM CARD === */
    .pkm-card {
        border: 1px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .pkm-card:hover {
        background: #f1f5f9;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }

    .pkm-card-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #2563eb;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .pkm-card-subtitle {
        font-size: 1rem;
        font-weight: 600;
        margin-top: 1rem;
        margin-bottom: 0.75rem;
        color: #1e293b;
    }

    /* === EMPTY STATE === */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #64748b;
    }

    .empty-state i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    .empty-state p {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .card {
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
        }

        .content-title {
            font-size: 1.125rem;
        }

        .tab-navigation {
            gap: 0.25rem;
        }

        .tab-button {
            font-size: 0.875rem;
            padding: 0.75rem 1rem;
        }

        .table thead th,
        .table tbody td {
            font-size: 0.875rem;
            padding: 0.75rem 0.5rem;
        }

        .btn-link {
            font-size: 0.8rem;
            padding: 0.4rem 0.75rem;
        }

        .pkm-card {
            padding: 1rem;
        }

        .profile-info strong {
            min-width: 120px;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-dosen-wrapper">
    
    {{-- PROFIL DOSEN --}}
    <div class="card">
        <a href="{{ route('admin.dosen.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Dosen
        </a>
        
        <div class="divider"></div>
        
        <h2 class="section-title">
            <i class="fas fa-user"></i>
            Profil Dosen
        </h2>
        
        <div class="profile-info">
            <p><strong>Nama:</strong> {{ $dosen->nama_dosen }}</p>
            <p><strong>NIDN:</strong> {{ $dosen->nidn }}</p>
            <p><strong>Program Studi:</strong> {{ $dosen->prodi }}</p>
            <p><strong>Email:</strong> {{ $dosen->email }}</p>
        </div>
    </div>

    {{-- TAB DATA --}}
    <div class="card">
        <div class="tab-navigation">
            <button class="tab-button active" onclick="openTab(event, 'jurnal')">
                <i class="fas fa-book-open"></i> 
                Publikasi Jurnal ({{ $dosen->jurnals->count() }})
            </button>
            <button class="tab-button" onclick="openTab(event, 'pkm')">
                <i class="fas fa-lightbulb"></i> 
                Kegiatan PKM ({{ $dosen->pkms->count() }})
            </button>
        </div>

        {{-- JURNAL --}}
        <div id="jurnal" class="tab-content active">
            <h3 class="content-title">Daftar Publikasi Jurnal</h3>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Jurnal</th>
                            <th style="width: 120px;">Tahun</th>
                            <th style="width: 150px;">Link</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dosen->jurnals as $jurnal)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $jurnal->nama_jurnal }}</td>
                                <td>{{ $jurnal->tahun_rilis }}</td>
                                <td>
                                    <a href="{{ $jurnal->link_jurnal }}" target="_blank" class="btn-link">
                                        <i class="fas fa-external-link-alt"></i> Kunjungi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-book-open"></i>
                                        <p>Tidak ada data jurnal.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PKM --}}
        <div id="pkm" class="tab-content">
            <h3 class="content-title">Daftar Kegiatan PKM</h3>
            @forelse ($dosen->pkms as $pkm)
                <div class="pkm-card">
                    <h4 class="pkm-card-title">
                        <span>{{ $loop->iteration }}.</span>
                        {{ $pkm->jenis_pkm }}
                    </h4>
                    <h5 class="pkm-card-subtitle">Luaran:</h5>
                    <div class="table-wrapper">
                        <table class="table">
                            <tbody>
                                @forelse ($pkm->luarans as $luaran)
                                    <tr>
                                        <td style="width: 180px;"><strong>Tipe Luaran</strong></td>
                                        <td>{{ Str::ucfirst($luaran->tipe) }}</td>
                                    </tr>
                                    @if ($luaran->tipe == 'jurnal')
                                        <tr>
                                            <td><strong>Nama Jurnal</strong></td>
                                            <td>{{ $luaran->nama_jurnal ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Tahun</strong></td>
                                            <td>{{ $luaran->tahun_rilis ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Link</strong></td>
                                            <td>
                                                <a href="{{ $luaran->link_jurnal }}" target="_blank" class="btn-link">
                                                    <i class="fas fa-external-link-alt"></i> Kunjungi
                                                </a>
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td><strong>Foto</strong></td>
                                            <td>
                                                <a href="{{ asset('storage/' . $luaran->path_foto) }}" target="_blank" class="btn-link">
                                                    <i class="fas fa-image"></i> Lihat Foto
                                                </a>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="2">
                                            <div class="empty-state">
                                                <i class="fas fa-info-circle"></i>
                                                <p>Tidak ada data luaran untuk PKM ini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-lightbulb"></i>
                    <p>Tidak ada data PKM.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openTab(evt, tabName) {
        // Hide all tab contents
        const tabContents = document.getElementsByClassName("tab-content");
        for (let i = 0; i < tabContents.length; i++) {
            tabContents[i].classList.remove("active");
        }

        // Remove active class from all buttons
        const tabButtons = document.getElementsByClassName("tab-button");
        for (let i = 0; i < tabButtons.length; i++) {
            tabButtons[i].classList.remove("active");
        }

        // Show current tab and mark button as active
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }

    // Initialize first tab on page load
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector(".tab-button").click();
    });
</script>
@endpush