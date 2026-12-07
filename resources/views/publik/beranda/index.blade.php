@extends('layouts.utama')

@section('judul', 'KosManager - Sistem Informasi Penyewaan dan Pembayaran Kos')

@section('deskripsi', 'Temukan hunian kos yang nyaman dan sesuai kebutuhan Anda.')

@section('konten')

@php
    $contoh = require resource_path('data/data_contoh_kosmanager.php');
@endphp

<div class="min-h-screen bg-[#f7f8f5] text-[#25342d]">

    {{-- NAVIGASI PALING ATAS: TANPA BAR HIJAU --}}

    <header class="navbar-utama sticky top-0 z-50 h-[72px] border-b border-[#e8eae6] bg-white">
        <div class="mx-auto flex h-[72px] max-w-[1360px] items-center justify-between gap-5 px-5 md:px-10">

            <a href="#beranda" class="flex shrink-0 items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#e9f4ed] text-[#145b46]">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 10 9-7 9 7M5 9v12h5v-7h4v7h5V9"/>
                    </svg>
                </span>

                <span>
                    <span class="block text-xl font-bold tracking-tight text-[#145b46]">
                        KosManager<span class="text-[#c69b52]">.</span>
                    </span>
                    <span class="mt-0.5 block text-[11px] text-[#657167]">
                        Manajemen kos, lebih mudah
                    </span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 lg:flex">
                <a href="#beranda" data-nav-link class="nav-tautan-aktif text-sm font-semibold">Beranda</a>
                <a href="#kamar" data-nav-link class="nav-tautan text-sm">Daftar Kamar</a>
                <a href="#fasilitas" data-nav-link class="nav-tautan text-sm">Fasilitas</a>
                <a href="#cara-menyewa" data-nav-link class="nav-tautan text-sm">Cara Menyewa</a>
                <a href="#kontak" data-nav-link class="nav-tautan text-sm">Kontak</a>
            </nav>

            <a href="#kamar" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#145b46] px-5 text-sm font-semibold text-white transition hover:bg-[#103f34]">
                Cari Kamar
            </a>

        </div>
    </header>

    <main class="mx-auto max-w-[1360px] px-5 pb-8 pt-2 md:px-10 md:pt-2">

        {{-- HERO --}}

        <section id="beranda" class="hero-utama relative isolate flex items-center overflow-hidden rounded-2xl bg-[#123e32]">

            <img
                src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1800&q=85"
                alt="Interior hunian nyaman"
                class="absolute inset-0 -z-20 h-full w-full object-cover"
            >

            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#102b20]/95 via-[#102b20]/65 to-[#102b20]/15"></div>

            <div class="hero-isi max-w-[730px] px-7 py-8 text-white md:px-14 md:py-8">

                <span class="mb-4 inline-flex rounded-full border border-white/40 bg-white/10 px-4 py-2 text-xs font-semibold tracking-wider">
                    {{ $contoh['identitas']['label'] }} · HUNIAN NYAMAN
                </span>

                <h1 class="hero-judul mb-4 text-[42px] font-semibold leading-[1.08] tracking-[-1.7px] md:text-[64px]">
                    Kos nyaman,<br>
                    hidup lebih tenang.
                </h1>

                <p class="hero-deskripsi mb-5 max-w-[450px] text-base leading-7 text-white/90">
                    Temukan ruang untuk beristirahat, bertumbuh,
                    dan merasa seperti di rumah sendiri.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="#kamar" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-[#145b46] px-6 text-sm font-semibold text-white hover:bg-[#247a5c]">
                        Lihat Kamar →
                    </a>

                    <a href="#cara-menyewa" class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white/70 bg-white px-6 text-sm font-semibold text-[#35443d] hover:bg-[#f5f6f3]">
                        Cara Menyewa
                    </a>
                </div>

                <div class="hero-ringkasan mt-7 flex flex-wrap gap-8 border-t border-white/30 pt-4">
                    @foreach ($contoh['ringkasan'] as $ringkasan)
                        <div>
                            <p class="text-2xl font-bold">{{ $ringkasan['angka'] }}</p>
                            <p class="mt-1 text-xs text-white/80">{{ $ringkasan['judul'] }}</p>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

        {{-- IDENTITAS DATA CONTOH --}}

        <div class="mt-5 flex items-center gap-2 rounded-lg border border-[#e9d7a8] bg-[#fff9e9] px-4 py-3 text-xs text-[#805d20]">
            <span class="font-bold">ⓘ DATA DEMO</span>
            <span>Informasi kamar dan harga pada halaman ini merupakan data contoh, bukan penawaran sebenarnya.</span>
        </div>

        {{-- KAMAR --}}

        <section id="kamar" class="scroll-mt-[84px] py-14">

            <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="mb-3 text-sm font-semibold tracking-[.15em] text-[#416b52]">PILIHAN HUNIAN</p>
                    <h2 class="text-3xl font-semibold tracking-[-1px] md:text-4xl">Temukan kamar yang tepat.</h2>
                    <p class="mt-3 text-sm leading-7 text-[#657167]">Berbagai pilihan kamar untuk kebutuhan tempat tinggal Anda.</p>
                </div>

                <span class="rounded-full bg-[#e9f4ed] px-4 py-2 text-xs font-semibold text-[#145b46]">
                    {{ count($contoh['kamar']) }} contoh kamar
                </span>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">

                @foreach ($contoh['kamar'] as $kamar)
                    <article class="overflow-hidden rounded-xl border border-[#e8eae6] bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                        <div class="relative h-[210px] overflow-hidden bg-[#e8eae6]">
                            <img
                                src="{{ $kamar['foto'] }}"
                                alt="{{ $kamar['tipe'] }}"
                                class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                loading="lazy"
                            >

                            <span class="absolute left-3 top-3 rounded-full bg-white px-3 py-1.5 text-[11px] font-semibold text-[#145b46] shadow">
                                {{ $kamar['nomor'] }}
                            </span>

                            <span class="absolute right-3 top-3 rounded-full px-3 py-1.5 text-[11px] font-semibold shadow {{ $kamar['status'] === 'Tersedia' ? 'bg-[#e7f5e9] text-[#247442]' : 'bg-[#f3e9e6] text-[#99523f]' }}">
                                {{ $kamar['status'] }}
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-base font-bold">{{ $kamar['tipe'] }}</h3>

                            <p class="mt-2 text-xs text-[#657167]">
                                Ukuran {{ $kamar['ukuran'] }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($kamar['fasilitas'] as $fasilitas)
                                    <span class="rounded-md bg-[#f3f5f1] px-2 py-1 text-[10px] text-[#526158]">
                                        {{ $fasilitas }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="mt-5 border-t border-[#e8eae6] pt-4">
                                <p class="text-[11px] text-[#657167]">Harga sewa mulai</p>
                                <p class="mt-1 text-xl font-bold text-[#145b46]">
                                    Rp{{ number_format($kamar['harga'], 0, ',', '.') }}
                                    <span class="text-xs font-normal text-[#657167]">/{{ $kamar['periode'] }}</span>
                                </p>
                            </div>

                            <button
                                type="button"
                                class="tombol-detail-kamar mt-5 inline-flex min-h-11 w-full items-center justify-center gap-3 rounded-lg border border-[#e1e4df] bg-white px-5 text-sm font-semibold text-[#35443d] transition duration-300 hover:border-[#145b46] hover:bg-[#f3f7f3] hover:text-[#145b46] focus:outline-none focus:ring-2 focus:ring-[#145b46]/30"
                                data-detail-kamar
                                data-nama="{{ $kamar['tipe'] }}"
                                data-nomor="{{ $kamar['nomor'] }}"
                                data-status="{{ $kamar['status'] }}"
                                data-ukuran="{{ $kamar['ukuran'] }}"
                                data-harga="Rp{{ number_format($kamar['harga'], 0, ',', '.') }}"
                                data-periode="{{ $kamar['periode'] }}"
                                data-foto="{{ $kamar['foto'] }}"
                                data-fasilitas="{{ implode(' · ', $kamar['fasilitas']) }}"
                            >
                                <span>Lihat Detail Kamar</span>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </button>

                        </div>
                    </article>
                @endforeach

            </div>

            {{-- KOSMANAGER-DETAIL-KAMAR-V1 --}}
            <div
                id="detailKamarModal"
                class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-[#102b20]/65 p-4 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                aria-labelledby="detailKamarJudul"
            >
                <div class="relative my-auto w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">

                    <button
                        type="button"
                        id="tutupDetailKamar"
                        class="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-xl text-[#35443d] shadow transition hover:bg-[#e9f4ed]"
                        aria-label="Tutup detail kamar"
                    >
                        ×
                    </button>

                    <div class="relative h-64 overflow-hidden bg-[#e8eae6] sm:h-80">
                        <img
                            id="detailKamarFoto"
                            src=""
                            alt="Foto kamar"
                            class="h-full w-full object-cover"
                        >
                        <span
                            id="detailKamarStatus"
                            class="absolute bottom-4 left-4 rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#145b46] shadow"
                        ></span>
                    </div>

                    <div class="p-6 sm:p-8">

                        <p class="text-xs font-semibold tracking-[.15em] text-[#416b52]">
                            INFORMASI KAMAR
                        </p>

                        <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 id="detailKamarJudul" class="text-2xl font-bold text-[#25342d]"></h2>
                                <p id="detailKamarNomor" class="mt-1 text-sm text-[#657167]"></p>
                            </div>

                            <span
                                id="detailKamarUkuran"
                                class="rounded-lg bg-[#f3f5f1] px-3 py-2 text-sm font-semibold text-[#526158]"
                            ></span>
                        </div>

                        <div class="mt-6 border-t border-[#e8eae6] pt-5">
                            <p class="text-xs text-[#657167]">Harga sewa</p>
                            <p class="mt-1 text-2xl font-bold text-[#145b46]">
                                <span id="detailKamarHarga"></span>
                                <span id="detailKamarPeriode" class="text-sm font-normal text-[#657167]"></span>
                            </p>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-sm font-bold text-[#25342d]">Fasilitas kamar</h3>
                            <div id="detailKamarFasilitas" class="mt-3 flex flex-wrap gap-2"></div>
                        </div>

                        <button
                            type="button"
                            id="tutupDetailKamarBawah"
                            class="mt-8 inline-flex min-h-11 w-full items-center justify-center rounded-lg bg-[#145b46] px-5 text-sm font-semibold text-white transition hover:bg-[#103f34]"
                        >
                            Tutup Detail
                        </button>

                    </div>
                </div>
            </div>

        </section>

        {{-- FASILITAS --}}

        <section id="fasilitas" class="scroll-mt-[84px] rounded-2xl bg-[#f0eee5] p-7 md:p-10">

            <div class="mb-8 max-w-2xl">
                <p class="mb-3 text-sm font-semibold tracking-[.15em] text-[#416b52]">FASILITAS HUNIAN</p>
                <h2 class="text-3xl font-semibold tracking-[-1px] md:text-4xl">Semua untuk kenyamanan Anda.</h2>
                <p class="mt-3 text-sm leading-7 text-[#59675e]">
                    Contoh fasilitas yang dapat dikelola dan disesuaikan oleh pemilik kos.
                </p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @foreach ($contoh['fasilitas'] as $fasilitas)
                    <div class="rounded-xl border border-[#e2e4da] bg-white p-5">
                        <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-[#e9f4ed] text-lg text-[#145b46]">
                            ✓
                        </span>
                        <h3 class="font-semibold">{{ $fasilitas['nama'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-[#657167]">{{ $fasilitas['keterangan'] }}</p>
                    </div>
                @endforeach

            </div>
        </section>

        {{-- CARA MENYEWA --}}

        <section id="cara-menyewa" class="scroll-mt-[84px] py-16">

            <div class="mb-8">
                <p class="mb-3 text-sm font-semibold tracking-[.15em] text-[#416b52]">PROSES PENYEWAAN</p>
                <h2 class="text-3xl font-semibold tracking-[-1px] md:text-4xl">Enam langkah menuju hunian baru.</h2>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($contoh['langkah_sewa'] as $index => $langkah)
                    <article class="rounded-xl border border-[#e8eae6] bg-white p-6">
                        <span class="mb-6 flex h-11 w-11 items-center justify-center rounded-full bg-[#e9f4ed] text-sm font-bold text-[#145b46]">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <h3 class="text-base font-bold">{{ $langkah['judul'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-[#657167]">{{ $langkah['keterangan'] }}</p>
                    </article>
                @endforeach

            </div>
        </section>

        {{-- ATURAN --}}

        <section class="grid gap-8 rounded-2xl border border-[#e8eae6] bg-white p-7 md:grid-cols-2 md:p-10">

            <div>
                <p class="mb-3 text-sm font-semibold tracking-[.15em] text-[#416b52]">ATURAN HUNIAN</p>
                <h2 class="text-3xl font-semibold leading-tight tracking-[-1px]">Saling menghargai, sama-sama nyaman.</h2>
                <p class="mt-4 text-sm leading-7 text-[#657167]">
                    Contoh peraturan yang nantinya dapat diatur oleh pemilik kos.
                </p>
            </div>

            <div class="space-y-4">
                @foreach ($contoh['aturan'] as $aturan)
                    <div class="flex gap-3 text-sm leading-7 text-[#526158]">
                        <span class="font-bold text-[#145b46]">✓</span>
                        <span>{{ $aturan }}</span>
                    </div>
                @endforeach
            </div>

        </section>

        {{-- KONTAK --}}

        <section id="kontak" class="mt-16 scroll-mt-[84px] overflow-hidden rounded-2xl bg-[#edf1e8] md:grid md:grid-cols-2">

            <div class="p-7 md:p-10">
                <p class="mb-3 text-sm font-semibold tracking-[.15em] text-[#416b52]">LOKASI & KONTAK</p>

                <h2 class="text-3xl font-semibold leading-tight tracking-[-1px]">
                    Kenali hunian Anda lebih dekat.
                </h2>

                <div class="mt-7 space-y-4 text-sm">
                    <div>
                        <p class="text-xs text-[#657167]">Nama properti contoh</p>
                        <p class="mt-1 font-semibold">{{ $contoh['identitas']['nama_kos'] }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-[#657167]">Alamat contoh</p>
                        <p class="mt-1 font-semibold">{{ $contoh['identitas']['alamat'] }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-[#657167]">Nomor kontak contoh</p>
                        <p class="mt-1 font-semibold">{{ $contoh['identitas']['telepon'] }}</p>
                    </div>
                </div>

            </div>

            <img
                src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1000&q=85"
                alt="Area hunian"
                class="h-full min-h-[300px] w-full object-cover"
                loading="lazy"
            >

        </section>

    </main>

    {{-- FOOTER --}}

    <footer class="mt-10 bg-[#123e32] text-white">

        <div class="mx-auto grid max-w-[1360px] gap-10 px-5 py-12 md:grid-cols-2 md:px-10">

            <div>
                <p class="text-2xl font-bold">
                    KosManager<span class="text-[#c69b52]">.</span>
                </p>

                <p class="mt-4 max-w-md text-sm leading-7 text-white/70">
                    Sistem informasi penyewaan dan pembayaran kos
                    untuk pengelolaan hunian yang lebih mudah.
                </p>
            </div>

            <div class="md:text-right">
                <p class="text-sm font-semibold">Navigasi</p>

                <div class="mt-4 flex flex-wrap gap-5 text-sm text-white/70 md:justify-end">
                    <a href="#beranda" class="hover:text-white">Beranda</a>
                    <a href="#kamar" class="hover:text-white">Kamar</a>
                    <a href="#fasilitas" class="hover:text-white">Fasilitas</a>
                    <a href="#cara-menyewa" class="hover:text-white">Cara Menyewa</a>
                    <a href="#kontak" class="hover:text-white">Kontak</a>
                </div>
            </div>

        </div>

        <div class="border-t border-white/15 px-5 py-5 text-center text-xs text-white/60">
            © {{ date('Y') }} KosManager. Hak cipta dilindungi.
            <span class="mx-1">·</span>
            Pratinjau data contoh
        </div>

    </footer>

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tinggiNavbar = 72;
    const preferKurangiGerakan = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    ).matches;

    const tautanNavigasi = Array.from(
        document.querySelectorAll('header nav a[data-nav-link]')
    );

    const idBagian = [
        'beranda',
        'kamar',
        'fasilitas',
        'cara-menyewa',
        'kontak'
    ];

    const bagianNavigasi = idBagian
        .map(function (id) {
            return document.getElementById(id);
        })
        .filter(Boolean);

    function aturNavigasiAktif(id) {
        tautanNavigasi.forEach(function (tautan) {
            const aktif = tautan.getAttribute('href') === '#' + id;

            tautan.classList.toggle('nav-tautan-aktif', aktif);
            tautan.classList.toggle('nav-tautan', !aktif);

            if (aktif) {
                tautan.setAttribute('aria-current', 'location');
            } else {
                tautan.removeAttribute('aria-current');
            }
        });
    }

    /*
     * Scroll spy berdasarkan posisi bagian terhadap navbar.
     * Tidak menggunakan intersectionRatio karena ukuran setiap
     * bagian berbeda dan beberapa bagian lebih tinggi dari layar.
     */
    let jadwalScroll = false;

    function perbaruiNavigasiSaatScroll() {
        jadwalScroll = false;

        if (window.scrollY <= 35) {
            aturNavigasiAktif('beranda');
            return;
        }

        let bagianAktif = 'beranda';
        const batasAktif = tinggiNavbar + 35;

        bagianNavigasi.forEach(function (bagian) {
            const posisi = bagian.getBoundingClientRect().top;

            if (posisi <= batasAktif) {
                bagianAktif = bagian.id;
            }
        });

        aturNavigasiAktif(bagianAktif);
    }

    window.addEventListener('scroll', function () {
        if (!jadwalScroll) {
            window.requestAnimationFrame(perbaruiNavigasiSaatScroll);
            jadwalScroll = true;
        }
    }, { passive: true });

    window.addEventListener('resize', perbaruiNavigasiSaatScroll);

    /*
     * Klik menu:
     * bagian langsung ditempatkan tepat di bawah navbar.
     */
    document.querySelectorAll('a[href^="#"]').forEach(function (tautan) {
        tautan.addEventListener('click', function (event) {
            const tujuan = tautan.getAttribute('href');

            if (!tujuan || tujuan === '#') {
                return;
            }

            const elemenTujuan = document.getElementById(
                tujuan.substring(1)
            );

            if (!elemenTujuan) {
                return;
            }

            event.preventDefault();

            if (elemenTujuan.id) {
                aturNavigasiAktif(elemenTujuan.id);
            }

            const posisiTujuan =
                window.scrollY +
                elemenTujuan.getBoundingClientRect().top -
                tinggiNavbar;

            window.scrollTo({
                top: Math.max(0, posisiTujuan),
                behavior: preferKurangiGerakan ? 'auto' : 'smooth'
            });

            if (history.replaceState) {
                history.replaceState(null, '', tujuan);
            }
        });
    });

    /*
     * Animasi kemunculan elemen.
     */
    const bagianAnimasi = document.querySelectorAll(
        'main > section, main > div.rounded-xl'
    );

    const kartuAnimasi = document.querySelectorAll(
        '#kamar article, #fasilitas .grid > div, #cara-menyewa article'
    );

    bagianAnimasi.forEach(function (elemen, index) {
        elemen.classList.add('animasi-muncul');
        elemen.style.setProperty(
            '--jeda-animasi',
            Math.min(index * 70, 280) + 'ms'
        );
    });

    kartuAnimasi.forEach(function (elemen, index) {
        elemen.classList.add('animasi-muncul', 'animasi-kartu');
        elemen.style.setProperty(
            '--jeda-animasi',
            (index % 4) * 70 + 'ms'
        );
    });

    if (
        preferKurangiGerakan ||
        !('IntersectionObserver' in window)
    ) {
        document.querySelectorAll('.animasi-muncul').forEach(function (elemen) {
            elemen.classList.add('animasi-terlihat');
        });
    } else {
        const pengamatAnimasi = new IntersectionObserver(
            function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animasi-terlihat');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.08,
                rootMargin: '0px 0px -25px 0px'
            }
        );

        document.querySelectorAll('.animasi-muncul').forEach(function (elemen) {
            pengamatAnimasi.observe(elemen);
        });
    }

    perbaruiNavigasiSaatScroll();
});
</script>
@endpush
@endsection
