@php
    $identitasTopbar = $identitasTopbar
        ?? ($data['identitas'] ?? ($dataIdentitas['identitas'] ?? null));

    if (!is_array($identitasTopbar)) {
        $sumberIdentitasTopbar = require resource_path('data/data_contoh_admin.php');
        $identitasTopbar = $sumberIdentitasTopbar['identitas'] ?? [
            'inisial' => 'AR',
            'pengelola' => 'Aditya Ramadhan',
            'jabatan' => 'Pengelola Kos',
        ];
    }
@endphp

<header class="topbar">
    <div class="topbar-left">
        <button type="button"
                class="mobile-menu"
                id="mobileMenu"
                aria-label="Buka menu">
            <svg viewBox="0 0 24 24" width="17" height="17"
                 fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <span class="breadcrumb">
            Ruang kerja <span>/</span>
            <b>{{ $judulTopbar ?? 'Dasbor' }}</b>
        </span>
    </div>

    <input class="dash-search"
           id="menuSearch"
           type="search"
           placeholder="Cari menu atau halaman..."
           aria-label="Cari menu atau halaman">

    <div class="top-user">
        <span class="avatar">{{ $identitasTopbar['inisial'] ?? 'AR' }}</span>

        <span class="user-label">
            <b>{{ $identitasTopbar['pengelola'] ?? 'Aditya Ramadhan' }}</b>
            <small>
                {{ $identitasTopbar['jabatan'] ?? 'Pengelola Kos' }}
            </small>
        </span>
    </div>
</header>