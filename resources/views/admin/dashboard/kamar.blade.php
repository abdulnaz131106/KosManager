@extends('layouts.admin')

@section('judul', 'Data Kamar')

@push('styles')
<style>
:root {
            --hijau: #145b46;
            --sidebar: #123e32;
            --latar: #f7f7f3;
            --teks: #242d2a;
            --abu: #647065;
            --garis: #edf0e8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--latar);
            color: var(--teks);
            font-family: "Plus Jakarta Sans", "Inter", Arial, sans-serif;
        }

        .km-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 30;
            display: flex;
            width: 252px;
            flex-direction: column;
            background: var(--sidebar);
            color: white;
        }

        .km-brand {
            display: flex;
            height: 86px;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }

        .km-brand-icon {
            display: grid;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 12px;
            background: rgba(255,255,255,.12);
            font-size: 21px;
        }

        .km-brand-name {
            font-size: 20px;
            font-weight: 750;
            letter-spacing: -.8px;
        }

        .km-brand-sub {
            margin-top: 4px;
            color: #c0d4ca;
            font-size: 11px;
        }

        .km-kos {
            display: flex;
            align-items: center;
            gap: 11px;
            margin: 20px 16px 22px;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 10px;
            background: rgba(255,255,255,.05);
        }

        .km-kos-icon {
            display: grid;
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            place-items: center;
            border-radius: 9px;
            background: #efe7d2;
            color: #325540;
        }

        .km-kos-name { font-size: 13px; font-weight: 700; }
        .km-kos-address { margin-top: 4px; color: #c0d4ca; font-size: 11px; }

        .km-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0 12px 18px;
            scrollbar-width: thin;
        }

        .km-group { margin-bottom: 20px; }

        .km-group-title {
            margin: 0 0 8px;
            padding: 0 11px;
            color: #b2c8bb;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .km-link {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 11px;
            margin-bottom: 3px;
            padding: 0 11px;
            border-radius: 8px;
            color: #d9e6dc;
            font-size: 12px;
            text-decoration: none;
            transition: .18s ease;
        }

        .km-link:hover { background: rgba(255,255,255,.10); }

        .km-link.active {
            background: #34785c;
            color: white;
            font-weight: 700;
            box-shadow: 0 2px 5px rgba(0,0,0,.08);
        }

        .km-link-icon {
            width: 19px;
            flex-shrink: 0;
            text-align: center;
            font-size: 15px;
        }

        .km-sidebar-footer {
            padding: 15px 18px;
            border-top: 1px solid rgba(255,255,255,.13);
            color: #c0d4ca;
            font-size: 11px;
        }

        .km-main {
            min-height: 100vh;
            margin-left: 252px;
        }

        .km-topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            height: 76px;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 0 34px;
            border-bottom: 1px solid #e9ece5;
            background: rgba(255,255,255,.94);
            backdrop-filter: blur(12px);
        }

        .km-top-label { color: #647065; font-size: 12px; }
        .km-top-right { display: flex; align-items: center; gap: 12px; }

        .km-avatar {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 50%;
            background: #e9eee3;
            color: #315b42;
            font-size: 12px;
            font-weight: 800;
        }

        .km-profile-name { font-size: 12px; font-weight: 700; }
        .km-profile-role { margin-top: 3px; color: var(--abu); font-size: 10px; }

        .km-content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 34px 40px;
        }

        .km-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .km-eyebrow {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            color: #62715f;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .6px;
        }

        .km-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #54875c;
        }

        .km-title {
            margin: 0;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .km-description {
            margin: 9px 0 0;
            color: var(--abu);
            font-size: 13px;
            line-height: 1.7;
        }

        .km-date {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 9px;
            padding: 0 13px;
            border: 1px solid #e0e5dc;
            border-radius: 9px;
            background: white;
            color: #526158;
            font-size: 12px;
            white-space: nowrap;
        }

        .km-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 23px;
            padding: 16px 18px;
            border: 1px solid #dfe7d8;
            border-radius: 11px;
            background: #edf1e8;
            color: #52674d;
            font-size: 12px;
            line-height: 1.8;
        }

        .km-info-icon {
            flex-shrink: 0;
            font-size: 17px;
        }

        .km-card {
            overflow: hidden;
            border: 1px solid #e9ece5;
            border-radius: 13px;
            background: white;
            box-shadow: 0 2px 8px rgba(30,50,35,.025);
        }

        .km-card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 21px 24px;
        }

        .km-card-title { margin: 0; font-size: 15px; font-weight: 800; }
        .km-card-subtitle { margin: 6px 0 0; color: var(--abu); font-size: 11px; }

        .km-tools {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 20px;
            border-top: 1px solid var(--garis);
            border-bottom: 1px solid var(--garis);
        }

        .km-filters { display: flex; flex-wrap: wrap; gap: 10px; }

        .km-search {
            display: flex;
            min-height: 42px;
            align-items: center;
            gap: 9px;
            padding: 0 12px;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
        }

        .km-search input {
            width: 230px;
            min-height: 40px;
            border: 0;
            outline: none;
            color: var(--teks);
            font: inherit;
            font-size: 12px;
        }

        .km-select {
            min-height: 42px;
            padding: 0 32px 0 12px;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
            color: #526158;
            font: inherit;
            font-size: 12px;
            outline: none;
        }

        .km-table-wrap { width: 100%; overflow-x: auto; }

        .km-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            white-space: nowrap;
            font-size: 12px;
        }

        .km-table th {
            padding: 15px 20px;
            background: #fafbf8;
            color: #647065;
            font-weight: 650;
        }

        .km-table td {
            padding: 16px 20px;
            border-top: 1px solid var(--garis);
            vertical-align: middle;
        }

        .km-table tbody tr:hover { background: #fcfdfb; }

        .km-code { color: #647065; font-weight: 650; }
        .km-room-name { font-weight: 750; }
        .km-room-desc { margin-top: 5px; color: #7b8579; font-size: 11px; }

        .km-status {
            display: inline-flex;
            min-height: 27px;
            align-items: center;
            gap: 6px;
            padding: 0 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 750;
        }

        .km-status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status-terisi { background: #e8f2e9; color: #39724a; }
        .status-kosong { background: #eff3e8; color: #71834d; }
        .status-dipesan { background: #fbf2df; color: #9b742f; }
        .status-perawatan { background: #f5eae5; color: #a45d43; }

        .km-detail-btn {
            min-height: 37px;
            padding: 0 10px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #145b46;
            cursor: pointer;
            font: inherit;
            font-size: 11px;
            font-weight: 750;
        }

        .km-detail-btn:hover { background: #edf4ed; }

        .km-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 20px;
            border-top: 1px solid var(--garis);
            color: var(--abu);
            font-size: 11px;
        }

        .km-page-buttons { display: flex; align-items: center; gap: 8px; }

        .km-page-btn {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
            color: #526158;
            cursor: pointer;
            font-size: 16px;
        }

        .km-page-btn:disabled { cursor: not-allowed; opacity: .35; }

        .km-page-number {
            min-width: 45px;
            text-align: center;
            color: #526158;
        }

        .km-empty {
            padding: 55px 20px;
            color: var(--abu);
            text-align: center;
            font-size: 12px;
        }

        .km-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 100;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(16,39,29,.48);
            backdrop-filter: blur(4px);
        }

        .km-modal-backdrop.show { display: flex; }

        .km-modal {
            width: 100%;
            max-width: 480px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 25px;
            border-radius: 16px;
            background: white;
            box-shadow: 0 20px 70px rgba(0,0,0,.18);
        }

        .km-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .km-modal-title { margin: 0; font-size: 18px; font-weight: 800; }

        .km-close {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 0;
            border-radius: 8px;
            background: #f4f5f1;
            cursor: pointer;
            font-size: 19px;
        }

        .km-detail-list { margin: 0 0 20px; }

        .km-detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid var(--garis);
            font-size: 12px;
        }

        .km-detail-row dt { color: var(--abu); }
        .km-detail-row dd { margin: 0; font-weight: 700; text-align: right; }

        .km-modal-note {
            padding: 13px;
            border-radius: 8px;
            background: #f0f4eb;
            color: #536b51;
            font-size: 11px;
            line-height: 1.8;
        }

        .km-modal-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .km-button {
            min-height: 40px;
            padding: 0 17px;
            border: 1px solid #e0e5dc;
            border-radius: 8px;
            background: white;
            color: #526158;
            cursor: pointer;
            font: inherit;
            font-size: 12px;
            font-weight: 700;
        }

        .km-button-primary {
            border-color: var(--hijau);
            background: var(--hijau);
            color: white;
        }

        .km-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid #e1e6dc;
            color: #647065;
            font-size: 10px;
        }

        @media(max-width: 1050px) {
            .km-sidebar { width: 220px; }
            .km-main { margin-left: 220px; }
            .km-content { padding: 25px 22px 35px; }
            .km-topbar { padding: 0 22px; }
        }

        @media(max-width: 760px) {
            .km-sidebar { display: none; }
            .km-main { margin-left: 0; }
            .km-topbar { height: 64px; padding: 0 17px; }
            .km-content { padding: 23px 15px 30px; }
            .km-heading { flex-direction: column; }
            .km-title { font-size: 25px; }
            .km-card-heading { padding: 18px; }
            .km-tools { padding: 13px; }
            .km-filters { width: 100%; }
            .km-search { flex: 1; }
            .km-search input { width: 100%; }
            .km-select { flex: 1; }
            .km-table th, .km-table td { padding: 14px 15px; }
        }

/* PENYEMPURNAAN UKURAN DATA KAMAR */

/* Area utama */
.km-content {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    margin: 0;
    padding: 20px 24px 24px;
    box-sizing: border-box;
}

/* Judul halaman */
.km-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 17px;
}

.km-title {
    font-size: clamp(22px, 2vw, 27px);
    line-height: 1.25;
    letter-spacing: -0.7px;
    margin: 5px 0 7px;
}

.km-description {
    font-size: 12.5px;
    line-height: 1.6;
    max-width: 650px;
}

.km-eyebrow {
    font-size: 10px;
    letter-spacing: 1px;
}

.km-date {
    font-size: 11px;
    padding: 9px 12px;
    white-space: nowrap;
}

/* Informasi halaman */
.km-info {
    padding: 11px 14px;
    gap: 10px;
    margin-bottom: 17px;
    font-size: 11.5px;
    line-height: 1.6;
    border-radius: 9px;
}

/* Kartu daftar kamar */
.km-card {
    width: 100%;
    min-width: 0;
    border-radius: 12px;
    overflow: hidden;
}

.km-card-heading {
    padding: 15px 17px;
}

.km-card-title {
    font-size: 15px;
    margin-bottom: 4px;
}

.km-card-subtitle {
    font-size: 11px;
}

/* Pencarian dan filter */
.km-tools {
    padding: 11px 16px;
}

.km-filters {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
}

.km-search {
    min-width: 220px;
    max-width: 360px;
    height: 36px;
}

.km-search input,
.km-select {
    height: 36px;
    font-size: 11.5px;
}

.km-select {
    min-width: 145px;
    padding: 0 11px;
}

/* Tabel */
.km-table-wrap {
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
}

.km-table {
    width: 100%;
    min-width: 760px;
    table-layout: fixed;
    border-collapse: collapse;
    font-size: 11.5px;
}

.km-table th {
    padding: 11px 10px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.km-table td {
    padding: 11px 10px;
    line-height: 1.5;
    vertical-align: middle;
    overflow-wrap: anywhere;
}

.km-table th:nth-child(1),
.km-table td:nth-child(1) {
    width: 8%;
}

.km-table th:nth-child(2),
.km-table td:nth-child(2) {
    width: 19%;
}

.km-table th:nth-child(3),
.km-table td:nth-child(3) {
    width: 9%;
}

.km-table th:nth-child(4),
.km-table td:nth-child(4) {
    width: 12%;
}

.km-table th:nth-child(5),
.km-table td:nth-child(5) {
    width: 30%;
}

.km-table th:nth-child(6),
.km-table td:nth-child(6) {
    width: 22%;
}

.km-code {
    font-size: 11.5px;
    font-weight: 700;
}

.km-room-name {
    font-size: 11.5px;
    font-weight: 650;
    line-height: 1.4;
}

.km-room-desc {
    font-size: 10px;
    line-height: 1.5;
    margin-top: 3px;
}

.km-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 10px;
    line-height: 1.4;
    white-space: nowrap;
}

.km-detail-btn {
    font-size: 10.5px;
    padding: 6px 9px;
    white-space: nowrap;
}

/* Pagination */
.km-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    font-size: 10.5px;
}

.km-page-btn {
    width: 29px;
    height: 29px;
    font-size: 15px;
}

.km-page-number {
    font-size: 10.5px;
}

/* Footer */
.km-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    padding: 15px 2px 0;
    font-size: 10px;
}

/* Modal detail */
.km-modal {
    width: min(460px, calc(100vw - 32px));
    max-height: calc(100vh - 36px);
    overflow-y: auto;
}

.km-modal-head {
    padding: 15px 18px;
}

.km-modal-title {
    font-size: 16px;
}

.km-detail-list {
    padding: 12px 18px;
}

.km-detail-row {
    padding: 9px 0;
    gap: 12px;
    font-size: 11.5px;
}

.km-modal-note {
    margin: 0 18px;
    padding: 10px 12px;
    font-size: 10.5px;
    line-height: 1.6;
}

.km-modal-actions {
    padding: 14px 18px;
}

.km-button {
    font-size: 11px;
    padding: 8px 14px;
}

/* Laptop dan layar menengah */
@media (max-width: 1100px) {
    .km-content {
        padding: 18px 18px 22px;
    }

    .km-table {
        min-width: 760px;
    }
}

/* Tablet dan ponsel */
@media (max-width: 768px) {
    .km-content {
        padding: 15px 12px 20px;
    }

    .km-heading {
        flex-direction: column;
        gap: 10px;
    }

    .km-title {
        font-size: 22px;
    }

    .km-date {
        align-self: flex-start;
    }

    .km-info {
        font-size: 11px;
    }

    .km-card-heading {
        padding: 13px;
    }

    .km-tools {
        padding: 10px 12px;
    }

    .km-filters {
        width: 100%;
    }

    .km-search {
        min-width: 100%;
        max-width: none;
    }

    .km-select {
        width: 100%;
    }

    .km-pagination {
        padding: 11px 12px;
    }

    .km-footer {
        font-size: 9px;
    }
}

@media (max-width: 480px) {
    .km-content {
        padding: 13px 10px 18px;
    }

    .km-title {
        font-size: 20px;
    }

    .km-description {
        font-size: 11.5px;
    }

    .km-pagination {
        align-items: flex-start;
        flex-direction: column;
    }

    .km-footer {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* PENYESUAIAN PENCARIAN AGAR SAMA DENGAN BERANDA */
.dash-search {
    height: 34px;
    width: min(290px, 30vw);
    border: 1px solid #e7ebe6;
    border-radius: 7px;
    padding: 0 11px;
    font-size: 10px;
    outline: none;
    background: #fafbf9;
    color: #263b30;
    font-family: inherit;
    box-sizing: border-box;
    transition: border-color .2s, box-shadow .2s;
}

.dash-search:focus {
    border-color: #6eaa88;
    box-shadow: 0 0 0 3px #4d9b6a16;
}

.global-search-wrap {
    width: min(290px, 30vw);
    flex: 0 1 290px;
}

.global-search-wrap .dash-search {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    padding-right: 32px;
}

@media (max-width: 900px) {
    .global-search-wrap {
        width: 190px;
        flex-basis: 190px;
    }
}

@media (max-width: 650px) {
    .global-search-wrap {
        width: 100%;
        max-width: none;
        flex: 1 1 100%;
    }

    .global-search-wrap .dash-search {
        width: 100%;
        max-width: none;
    }
}
/* PENYEMPURNAAN PENCARIAN MENU ADMIN */
.global-search-wrap {
    position: relative;
    display: block;
    width: min(290px, 30vw);
    flex: 0 1 290px;
    z-index: 100;
}

.global-search-wrap .dash-search {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    padding-right: 32px;
}

.global-search-wrap .global-search-icon {
    position: absolute;
    right: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #89958b;
    font-size: 14px;
    pointer-events: none;
}

.global-search-results {
    position: absolute;
    top: calc(100% + 9px);
    left: 0;
    right: 0;
    min-width: 260px;
    max-height: 340px;
    overflow-y: auto;
    padding: 7px;
    background: #fff;
    border: 1px solid #e7ebe6;
    border-radius: 10px;
    box-shadow: 0 12px 32px rgba(22, 54, 36, .14);
    z-index: 9999;
    display: none;
}

.global-search-results.show {
    display: block;
    animation: globalSearchAppear .15s ease-out;
}

.global-search-caption {
    padding: 7px 9px 8px;
    color: #89958b;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .8px;
    text-transform: uppercase;
}

.global-search-item {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 10px;
    border-radius: 7px;
    color: #405448;
    text-decoration: none;
    font-size: 11px;
    font-weight: 650;
    transition: background .15s ease, color .15s ease;
}

.global-search-item:hover,
.global-search-item:focus,
.global-search-item.selected {
    background: #edf5ef;
    color: #145b46;
    outline: none;
}

.global-search-item-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    border-radius: 7px;
    background: #f1f5f1;
    color: #527461;
    font-size: 12px;
}

.global-search-item-text {
    min-width: 0;
    flex: 1;
}

.global-search-item-text small {
    display: block;
    margin-top: 3px;
    color: #929b93;
    font-size: 9px;
    font-weight: 400;
}

.global-search-empty {
    padding: 18px 10px;
    text-align: center;
    color: #89958b;
    font-size: 11px;
    line-height: 1.6;
}

.global-search-hint {
    padding: 8px 9px 4px;
    margin-top: 5px;
    border-top: 1px solid #edf0ec;
    color: #9aa39b;
    font-size: 9px;
}

@keyframes globalSearchAppear {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

@media(max-width: 900px) {
    .global-search-wrap {
        width: min(220px, 28vw);
        flex-basis: 220px;
    }
}

@media(max-width: 650px) {
    .global-search-wrap {
        width: 100%;
        flex: 1 1 100%;
        order: 3;
    }

    .global-search-results {
        min-width: 0;
        width: 100%;
    }
}
</style>
@endpush

@section('konten')

@php
    $data = require resource_path('data/data_contoh_admin.php');
@endphp

<div class="admin-shell">

    <aside class="admin-sidebar" id="adminSidebar">
        <div class="brand">
            <span class="brand-logo">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>
                </svg>
            </span>
            <div>
                <div class="brand-name">KosManager</div>
                <div class="brand-sub">Admin Panel</div>
            </div>
        </div>

        <nav class="side-nav" id="sideNavigation">
            @php
                $menus = [
                    ['judul'=>'RUANG KERJA','items'=>[
                        ['Dashboard','grid',null],
                        ['Data Kamar','door','data-kamar'],
                        ['Fasilitas','spark','fasilitas'],
                        ['Kalender Kamar','calendar','kalender-kamar'],
                        ['Data Penyewa','users','data-penyewa'],
                        ['Pengajuan Sewa','clipboard','pengajuan-sewa'],
                        ['Data Penyewaan','contract','data-penyewaan'],
                        ['Perpanjangan Sewa','clock','perpanjangan-sewa']
                    ]],
                    ['judul'=>'KEUANGAN','items'=>[
                        ['Tagihan','receipt','tagihan'],
                        ['Pembayaran','wallet','pembayaran'],
                        ['Riwayat Transaksi','history','riwayat-transaksi'],
                        ['Nota dan Kuitansi','file','nota-kuitansi'],
                        ['Laporan Keuangan','chart','laporan-keuangan']
                    ]],
                    ['judul'=>'LAYANAN','items'=>[
                        ['Laporan Kerusakan','alert','laporan-kerusakan'],
                        ['Surat Perjanjian','contract','surat-perjanjian'],
                        ['Pengingat WhatsApp','message','pengingat-whatsapp']
                    ]],
                    ['judul'=>'PENGATURAN','items'=>[
                        ['Pengaturan Kos','spark','pengaturan-kos'],
                        ['Pengaturan Pembayaran','wallet','pengaturan-pembayaran'],
                        ['Pengaturan Denda','receipt','pengaturan-denda'],
                        ['Akun Admin','users','akun-admin']
                    ]],
                    ['judul'=>'SISTEM','items'=>[
                        ['Riwayat Aktivitas','history','riwayat-aktivitas']
                    ]]
                ];
            @endphp

            @foreach($menus as $kelompok)
                <div class="nav-group">
                    <div class="nav-title">{{ $kelompok['judul'] }}</div>

                    @foreach($kelompok['items'] as [$label,$icon,$slug])
                        @php
                            $aktif = $slug === 'data-kamar'
                                ? request()->routeIs('admin.dashboard.kamar')
                                : ($slug === null
                                    ? request()->routeIs('admin.dashboard')
                                    : request()->route('slug') === $slug);

                            $alamat = $slug === null
                                ? route('admin.dashboard')
                                : ($slug === 'data-kamar'
                                    ? route('admin.dashboard.kamar')
                                    : route('admin.dashboard.modul', ['slug' => $slug]));
                        @endphp

                        <a href="{{ $alamat }}"
                           class="nav-link {{ $aktif ? 'active' : '' }}"
                           data-menu="{{ strtolower($label) }}">
                            @include('admin.dashboard.partials.ikon',['nama'=>$icon])
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="nav-bottom">
            <a href="{{ url('/') }}" class="nav-link">
                @include('admin.dashboard.partials.ikon',['nama'=>'house'])
                <span>Lihat Website Publik</span>
            </a>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-main">

        @include('admin.dashboard.partials.topbar', ['judulTopbar' => 'Data Kamar', 'identitasTopbar' => $data['identitas']])

        <main class="km-content">
        <div class="km-heading">
            <div>
                <div class="km-eyebrow">
                    <span class="km-dot"></span>
                    RUANG KERJA PENGELOLA
                </div>
                <h1 class="km-title">Data Kamar</h1>
                <p class="km-description">
                    Kelola informasi kamar, pantau ketersediaan, dan lihat kondisi setiap kamar kos.
                </p>
            </div>

            <div class="km-date">
                <span>▦</span>
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="km-info">
            <span class="km-info-icon">ⓘ</span>
            <div>
                Daftar kamar menampilkan informasi kode, nama, status ketersediaan,
                dan keterangan kamar. Gunakan pencarian dan filter untuk menemukan
                kamar yang ingin diperiksa.
            </div>
        </div>

        @php
            $daftarKamar = require resource_path('data/data_contoh_kamar.php');
            $jumlahKamar = count($daftarKamar);
        @endphp

        <section class="km-card">
            <div class="km-card-heading">
                <div>
                    <h2 class="km-card-title">Daftar Kamar</h2>
                    <p class="km-card-subtitle">
                        {{ $jumlahKamar }} data kamar terdaftar
                    </p>
                </div>
            </div>

            <div class="km-tools">
                <div class="km-filters">
                    <label class="km-search">
                        <span style="color:#647065">⌕</span>
                        <input id="cariKamar"
                               type="search"
                               placeholder="Cari nama, kode, atau kamar..."
                               autocomplete="off">
                    </label>

                    <select id="filterStatus" class="km-select">
                        <option value="">Semua status</option>
                        <option value="Terisi">Terisi</option>
                        <option value="Kosong">Kosong</option>
                        <option value="Dipesan">Dipesan</option>
                        <option value="Perawatan">Perawatan</option>
                    </select>
                </div>
            </div>

            <div class="km-table-wrap">
                <table class="km-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama / Keterangan</th>
                            <th>Kamar</th>
                            <th>Status</th>
                            <th>Informasi</th>
                            <th>Tindakan</th>
                        </tr>
                    </thead>

                    <tbody id="tabelKamar">
                        @foreach($daftarKamar as $kamar)
                            <tr
                                data-kode="{{ strtolower($kamar['kode']) }}"
                                data-nama="{{ strtolower($kamar['nama']) }}"
                                data-status="{{ $kamar['status'] }}"
                                data-keterangan="{{ strtolower($kamar['keterangan']) }}"
                            >
                                <td class="km-code">{{ $kamar['kode'] }}</td>

                                <td>
                                    <div class="km-room-name">{{ $kamar['nama'] }}</div>
                                    <div class="km-room-desc">{{ $kamar['fasilitas'] }}</div>
                                </td>

                                <td>{{ $kamar['kamar'] }}</td>

                                <td>
                                    <span class="km-status status-{{ strtolower($kamar['status']) }}">
                                        {{ $kamar['status'] }}
                                    </span>
                                </td>

                                <td>{{ $kamar['keterangan'] }}</td>

                                <td>
                                    <button
                                        type="button"
                                        class="km-detail-btn"
                                        data-detail="{{ base64_encode(json_encode($kamar)) }}"
                                        onclick="lihatDetailKamar(this)">
                                        Lihat Detail →
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div id="tidakAdaData" class="km-empty" style="display:none">
                    Tidak ada kamar yang sesuai dengan pencarian atau filter.
                </div>
            </div>

            <div class="km-pagination">
                <span id="infoPagination">Menampilkan 1–10 dari 48 data</span>

                <div class="km-page-buttons">
                    <button type="button" id="halamanSebelumnya"
                            class="km-page-btn" aria-label="Halaman sebelumnya">
                        ‹
                    </button>

                    <span class="km-page-number" id="nomorHalaman">1 / 5</span>

                    <button type="button" id="halamanBerikutnya"
                            class="km-page-btn" aria-label="Halaman berikutnya">
                        ›
                    </button>
                </div>
            </div>
        </section>

        <footer class="km-footer">
            <span>© {{ date('Y') }} KosManager. Dikelola dengan tenang.</span>
            <span>Data contoh antarmuka · Belum terhubung ke database</span>
        </footer>
    </main>

    </div>
</div>

<div class="km-modal-backdrop" id="modalKamar" role="dialog"
     aria-modal="true" aria-labelledby="judulModalKamar">
    <div class="km-modal">
        <div class="km-modal-head">
            <h2 class="km-modal-title" id="judulModalKamar">Detail Kamar</h2>
            <button type="button" class="km-close"
                    onclick="tutupDetailKamar()" aria-label="Tutup">×</button>
        </div>

        <dl class="km-detail-list" id="isiDetailKamar"></dl>

        <div class="km-modal-note">
            Informasi ini merupakan data contoh untuk pratinjau antarmuka.
            Perubahan data kamar belum tersimpan ke database.
        </div>

        <div class="km-modal-actions">
            <button type="button" class="km-button km-button-primary"
                    onclick="tutupDetailKamar()">Tutup</button>
        </div>
    </div>
</div>



@endsection

@push('scripts')
<script>
(function () {
    const baris = Array.from(document.querySelectorAll('#tabelKamar tr'));
    const inputCari = document.getElementById('cariKamar');
    const filterStatus = document.getElementById('filterStatus');
    const info = document.getElementById('infoPagination');
    const nomor = document.getElementById('nomorHalaman');
    const kosong = document.getElementById('tidakAdaData');
    const tombolSebelumnya = document.getElementById('halamanSebelumnya');
    const tombolBerikutnya = document.getElementById('halamanBerikutnya');

    const perHalaman = 10;
    let halaman = 1;
    let hasil = [...baris];

    function terapkanFilter() {
        const kata = inputCari.value.trim().toLowerCase();
        const status = filterStatus.value;

        hasil = baris.filter(function (row) {
            const cocokKata =
                row.dataset.kode.includes(kata) ||
                row.dataset.nama.includes(kata) ||
                row.dataset.keterangan.includes(kata);

            const cocokStatus =
                status === '' || row.dataset.status === status;

            return cocokKata && cocokStatus;
        });

        halaman = 1;
        tampilkanHalaman();
    }

    function tampilkanHalaman() {
        const total = hasil.length;
        const jumlahHalaman = Math.max(1, Math.ceil(total / perHalaman));
        halaman = Math.min(halaman, jumlahHalaman);

        baris.forEach(function (row) {
            row.style.display = 'none';
        });

        const awal = (halaman - 1) * perHalaman;
        const akhir = Math.min(awal + perHalaman, total);

        hasil.slice(awal, akhir).forEach(function (row) {
            row.style.display = '';
        });

        kosong.style.display = total === 0 ? 'block' : 'none';

        info.textContent = total === 0
            ? 'Tidak ada data untuk ditampilkan'
            : `Menampilkan ${awal + 1}–${akhir} dari ${total} data`;

        nomor.textContent = `${halaman} / ${jumlahHalaman}`;
        tombolSebelumnya.disabled = halaman <= 1;
        tombolBerikutnya.disabled = halaman >= jumlahHalaman;
    }

    inputCari.addEventListener('input', terapkanFilter);
    filterStatus.addEventListener('change', terapkanFilter);

    tombolSebelumnya.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            tampilkanHalaman();
        }
    });

    tombolBerikutnya.addEventListener('click', function () {
        if (halaman < Math.ceil(hasil.length / perHalaman)) {
            halaman++;
            tampilkanHalaman();
        }
    });

    tampilkanHalaman();
})();

function lihatDetailKamar(button) {
    try {
        const data = JSON.parse(atob(button.dataset.detail));

        const rincian = [
            ['Kode Kamar', data.kode],
            ['Nama Kamar', data.nama],
            ['Nomor Kamar', data.kamar],
            ['Status', data.status],
            ['Fasilitas', data.fasilitas],
            ['Kapasitas', data.kapasitas],
            ['Keterangan', data.keterangan]
        ];

        const wadah = document.getElementById('isiDetailKamar');
        wadah.replaceChildren();

        rincian.forEach(function (item) {
            const baris = document.createElement('div');
            baris.className = 'km-detail-row';

            const label = document.createElement('dt');
            label.textContent = item[0];

            const nilai = document.createElement('dd');
            nilai.textContent = item[1];

            baris.append(label, nilai);
            wadah.appendChild(baris);
        });

        document.getElementById('modalKamar').classList.add('show');
    } catch (error) {
        alert('Detail kamar tidak dapat ditampilkan.');
        console.error(error);
    }
}

function tutupDetailKamar() {
    document.getElementById('modalKamar').classList.remove('show');
}

document.getElementById('modalKamar').addEventListener('click', function (event) {
    if (event.target === this) {
        tutupDetailKamar();
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        tutupDetailKamar();
    }
});

// Navigasi sidebar untuk tampilan perangkat seluler.
(function () {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const tombol = document.getElementById('mobileMenu');

    function tutupSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
    }

    tombol?.addEventListener('click', function () {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('show');
    });

    overlay?.addEventListener('click', tutupSidebar);

    document.querySelectorAll('#adminSidebar .nav-link').forEach(function (link) {
        link.addEventListener('click', tutupSidebar);
    });
})();

// PENYEMPURNAAN PENCARIAN MENU ADMIN
(function () {
    const input = document.getElementById('menuSearch');
    const sidebar = document.getElementById('sideNavigation');

    if (!input || !sidebar || input.dataset.searchEnhanced === 'true') {
        return;
    }

    input.dataset.searchEnhanced = 'true';

    const wrapper = document.createElement('div');
    wrapper.className = 'global-search-wrap';

    input.parentNode.insertBefore(wrapper, input);
    wrapper.appendChild(input);

    const icon = document.createElement('span');
    icon.className = 'global-search-icon';
    icon.textContent = '⌕';
    wrapper.appendChild(icon);

    const results = document.createElement('div');
    results.className = 'global-search-results';
    results.setAttribute('role', 'listbox');
    results.setAttribute('aria-label', 'Hasil pencarian menu');
    wrapper.appendChild(results);

    const semuaMenu = Array.from(
        sidebar.querySelectorAll('.nav-link')
    ).map(function (link) {
        return {
            nama: link.querySelector('span:last-child')?.textContent.trim()
                || link.textContent.trim(),
            url: link.href,
            kategori: link.closest('.nav-group')
                ?.querySelector('.nav-title')?.textContent.trim()
                || 'Menu Admin'
        };
    }).filter(function (item) {
        return item.nama && item.url;
    });

    let pilihanAktif = -1;
    let hasilSaatIni = [];

    function tutupHasil() {
        results.classList.remove('show');
        pilihanAktif = -1;
    }

    function tampilkanHasil(keyword) {
        results.replaceChildren();
        pilihanAktif = -1;

        if (!keyword) {
            tutupHasil();
            return;
        }

        const kata = keyword.toLocaleLowerCase('id-ID');

        hasilSaatIni = semuaMenu.filter(function (item) {
            return item.nama.toLocaleLowerCase('id-ID').includes(kata)
                || item.kategori.toLocaleLowerCase('id-ID').includes(kata);
        });

        if (hasilSaatIni.length === 0) {
            const kosong = document.createElement('div');
            kosong.className = 'global-search-empty';
            kosong.textContent = 'Menu "' + keyword + '" tidak ditemukan.';
            results.appendChild(kosong);
            results.classList.add('show');
            return;
        }

        const caption = document.createElement('div');
        caption.className = 'global-search-caption';
        caption.textContent = 'Halaman ditemukan (' + hasilSaatIni.length + ')';
        results.appendChild(caption);

        hasilSaatIni.slice(0, 8).forEach(function (item, index) {
            const link = document.createElement('a');
            link.className = 'global-search-item';
            link.href = item.url;
            link.setAttribute('role', 'option');
            link.dataset.index = String(index);

            const simbol = document.createElement('span');
            simbol.className = 'global-search-item-icon';
            simbol.textContent = '↗';

            const teks = document.createElement('span');
            teks.className = 'global-search-item-text';

            const nama = document.createElement('span');
            nama.textContent = item.nama;

            const kategori = document.createElement('small');
            kategori.textContent = item.kategori;

            teks.append(nama, kategori);
            link.append(simbol, teks);

            link.addEventListener('mouseenter', function () {
                pilih(index);
            });

            results.appendChild(link);
        });

        const petunjuk = document.createElement('div');
        petunjuk.className = 'global-search-hint';
        petunjuk.textContent = 'Gunakan ↑ ↓ untuk memilih, Enter untuk membuka, Esc untuk menutup.';
        results.appendChild(petunjuk);

        results.classList.add('show');
    }

    function pilih(index) {
        const item = results.querySelector(
            '.global-search-item[data-index="' + index + '"]'
        );

        if (!item) return;

        results.querySelectorAll('.global-search-item').forEach(function (link) {
            link.classList.remove('selected');
            link.setAttribute('aria-selected', 'false');
        });

        item.classList.add('selected');
        item.setAttribute('aria-selected', 'true');
        pilihanAktif = index;
    }

    input.addEventListener('input', function () {
        const keyword = input.value.trim();

        // Filter menu sidebar yang sudah tersedia.
        sidebar.querySelectorAll('.nav-link').forEach(function (link) {
            const cocok = link.textContent.toLocaleLowerCase('id-ID')
                .includes(keyword.toLocaleLowerCase('id-ID'));

            link.style.display = !keyword || cocok ? 'flex' : 'none';
        });

        sidebar.querySelectorAll('.nav-group').forEach(function (group) {
            const terlihat = Array.from(
                group.querySelectorAll('.nav-link')
            ).some(function (link) {
                return link.style.display !== 'none';
            });

            group.style.display = !keyword || terlihat ? '' : 'none';
        });

        tampilkanHasil(keyword);
    });

    input.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown') {
            if (!hasilSaatIni.length) return;
            event.preventDefault();
            pilih(Math.min(pilihanAktif + 1, Math.min(hasilSaatIni.length, 8) - 1));
        }

        if (event.key === 'ArrowUp') {
            if (!hasilSaatIni.length) return;
            event.preventDefault();
            pilih(Math.max(pilihanAktif - 1, 0));
        }

        if (event.key === 'Enter') {
            const item = results.querySelector(
                '.global-search-item[data-index="' + pilihanAktif + '"]'
            );

            if (item && results.classList.contains('show')) {
                event.preventDefault();
                window.location.href = item.href;
            } else if (hasilSaatIni.length === 1) {
                window.location.href = hasilSaatIni[0].url;
            }
        }

        if (event.key === 'Escape') {
            tutupHasil();
            input.blur();
        }
    });

    document.addEventListener('click', function (event) {
        if (!wrapper.contains(event.target)) {
            tutupHasil();
        }
    });

    input.addEventListener('focus', function () {
        if (input.value.trim()) {
            tampilkanHasil(input.value.trim());
        }
    });

    // Pulihkan seluruh menu jika pencarian dikosongkan.
    input.addEventListener('search', function () {
        if (!input.value) {
            sidebar.querySelectorAll('.nav-link').forEach(function (link) {
                link.style.display = 'flex';
            });

            sidebar.querySelectorAll('.nav-group').forEach(function (group) {
                group.style.display = '';
            });

            tutupHasil();
        }
    });
})();
</script>
@endpush
