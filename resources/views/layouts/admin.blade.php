<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dasbor Admin') - KosManager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --hijau:#174b3b;--hijau2:#28795c;--hijau3:#e9f3ec;
            --teks:#26332b;--abu:#78827a;--garis:#e9ede8;
            --latar:#f6f7f5;
        }
        *{box-sizing:border-box}
        body{margin:0;background:var(--latar);color:var(--teks);
            font-family:"Plus Jakarta Sans",Inter,Arial,sans-serif}
        a{text-decoration:none;color:inherit}
        button{font:inherit}
        .admin-sidebar{position:fixed;inset:0 auto 0 0;width:235px;
            display:flex;flex-direction:column;background:#123f32;color:#fff;
            z-index:40;transition:transform .25s ease}
        .brand{height:67px;display:flex;align-items:center;gap:10px;
            padding:0 19px;border-bottom:1px solid #ffffff18}
        .brand-logo{width:33px;height:33px;display:grid;place-items:center;
            background:#ffffff17;border-radius:10px;color:#f1dfb8}
        .brand-name{font-size:17px;font-weight:800;letter-spacing:-.5px}
        .brand-sub{font-size:9px;color:#b9cec3;margin-top:2px}
        .side-nav{flex:1;overflow-y:auto;padding:12px 9px}
        .nav-group{margin-bottom:14px}
        .nav-title{font-size:9px;font-weight:800;letter-spacing:1px;
            color:#91b3a1;padding:7px 10px}
        .nav-link{height:34px;display:flex;align-items:center;gap:10px;
            padding:0 10px;border-radius:7px;color:#d6e4dc;
            font-size:10px;margin:2px 0;transition:.2s}
        .nav-link svg{width:15px;height:15px;flex:none}
        .nav-link:hover{background:#ffffff14;color:#fff;transform:translateX(2px)}
        .nav-link.active{background:#347d5e;color:white}
        .nav-bottom{padding:10px;border-top:1px solid #ffffff1a}
        .admin-main{margin-left:235px;min-height:100vh}
        .topbar{height:61px;position:sticky;top:0;z-index:30;
            display:flex;align-items:center;justify-content:space-between;
            padding:0 25px;background:#ffffffed;border-bottom:1px solid var(--garis);
            backdrop-filter:blur(12px)}
        .breadcrumb{font-size:10px;color:#89928a}
        .breadcrumb b{color:#304238}
        .top-user{display:flex;align-items:center;gap:9px;font-size:10px}
        .avatar{width:31px;height:31px;border-radius:50%;display:grid;
            place-items:center;background:#eee8d8;color:#655b43;font-weight:800}
        .admin-content{max-width:1500px;margin:auto;padding:23px 25px 25px}
        .page-head{display:flex;align-items:flex-end;justify-content:space-between;
            gap:12px;margin-bottom:16px}
        .eyebrow{font-size:9px;font-weight:800;letter-spacing:1px;
            color:#778879;margin-bottom:6px}
        .page-title{font-size:24px;line-height:1.2;margin:0;
            font-weight:800;letter-spacing:-.8px}
        .page-desc{font-size:10px;color:#879087;margin:6px 0 0}
        .date-pill{border:1px solid var(--garis);border-radius:7px;
            background:white;padding:9px 11px;font-size:10px;color:#657267}
        .welcome{display:flex;align-items:center;justify-content:space-between;
            gap:12px;padding:13px 16px;margin-bottom:15px;
            border:1px solid #dce8dc;border-radius:9px;
            background:linear-gradient(105deg,#edf4e9,#f5f7f0)}
        .welcome-left{display:flex;align-items:center;gap:11px}
        .welcome-icon{width:35px;height:35px;border-radius:50%;
            display:grid;place-items:center;background:#fff;color:#557d5e}
        .welcome h2{font-size:12px;color:#31583b;margin:0;font-weight:800}
        .welcome p{font-size:9px;color:#748273;margin:4px 0 0}
        .soft-button{font-size:9px;font-weight:800;color:#2d6547;
            padding:9px 12px;background:white;border:1px solid #dce6d9;
            border-radius:7px;transition:.2s}
        .soft-button:hover{transform:translateY(-2px);box-shadow:0 5px 12px #183b2515}
        .stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));
            gap:11px;margin-bottom:18px}
        .stat-card{background:white;border:1px solid var(--garis);
            border-radius:9px;padding:14px;min-width:0;
            box-shadow:0 2px 8px #243a2604;animation:rise .5s both}
        .stat-card:nth-child(2){animation-delay:.07s}
        .stat-card:nth-child(3){animation-delay:.14s}
        .stat-card:nth-child(4){animation-delay:.21s}
        .stat-top{display:flex;justify-content:space-between;align-items:center;
            margin-bottom:11px}
        .stat-icon{width:32px;height:32px;border-radius:8px;
            display:grid;place-items:center;background:#eaf3ec;color:#347956}
        .stat-icon.gold{background:#fbf2df;color:#b27d2f}
        .stat-icon.red{background:#faece8;color:#c66a4e}
        .stat-icon svg{width:16px;height:16px}
        .stat-label{font-size:9px;color:#7d877e}
        .stat-value{font-size:21px;font-weight:800;letter-spacing:-.7px;
            margin-top:5px;overflow-wrap:anywhere}
        .stat-note{font-size:9px;color:#849087;margin-top:5px}
        .section-head{display:flex;align-items:center;justify-content:space-between;
            margin:0 0 9px}
        .section-head h2{font-size:13px;margin:0;font-weight:800}
        .section-head span{font-size:9px;color:#879187}
        .panels{display:grid;grid-template-columns:minmax(0,1.6fr) minmax(230px,1fr);
            gap:12px;margin-bottom:13px}
        .panel{background:white;border:1px solid var(--garis);
            border-radius:9px;overflow:hidden;min-width:0;
            box-shadow:0 2px 8px #243a2604}
        .panel-head{display:flex;align-items:center;justify-content:space-between;
            padding:13px 14px 0;gap:10px}
        .panel-head h3{font-size:11px;margin:0;font-weight:800}
        .panel-head small{font-size:9px;color:#8b948c}
        .chart{width:100%;height:175px;display:block;padding:8px 12px 0}
        .chart-grid{stroke:#edf0eb;stroke-width:1}
        .chart-label{fill:#929a92;font-size:9px}
        .chart-line{fill:none;stroke:#2e8564;stroke-width:2.5;
            stroke-linecap:round;stroke-linejoin:round;
            stroke-dasharray:900;stroke-dashoffset:900;
            animation:drawLine 1.7s .2s ease forwards}
        .chart-area{opacity:0;animation:fadeIn .8s .5s forwards}
        .chart-point{fill:white;stroke:#2e8564;stroke-width:2}
        .legend{display:flex;gap:15px;padding:0 15px 12px;
            color:#7e887f;font-size:9px}
        .legend i{display:inline-block;width:7px;height:7px;
            border-radius:50%;background:#2e8564;margin-right:5px}
        .status-content{display:flex;align-items:center;justify-content:center;
            gap:16px;padding:15px 10px 19px}
        .donut{width:125px;height:125px;flex:none;border-radius:50%;
            display:grid;place-items:center;position:relative;
            animation:donutIn .9s ease both}
        .donut:before{content:"";position:absolute;inset:14px;
            border-radius:50%;background:white}
        .donut-center{position:relative;text-align:center;z-index:1}
        .donut-center b{display:block;font-size:24px}
        .donut-center small{font-size:9px;color:#89938a}
        .status-legend{display:grid;gap:11px;font-size:9px;color:#788279}
        .status-legend span{display:flex;align-items:center;gap:7px}
        .status-legend i{width:8px;height:8px;border-radius:50%}
        .lower{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(260px,1fr);
            gap:12px}
        .activity-list{padding:2px 14px 7px}
        .activity-row{display:flex;align-items:center;gap:9px;
            padding:10px 0;border-bottom:1px solid #f0f2ee}
        .activity-row:last-child{border:0}
        .activity-icon{width:28px;height:28px;display:grid;place-items:center;
            border-radius:7px;background:#edf4ed;color:#47845f;flex:none}
        .activity-icon.gold{background:#fbf1df;color:#b27c31}
        .activity-icon svg{width:14px;height:14px}
        .activity-copy{flex:1;min-width:0}
        .activity-copy b{display:block;font-size:9px;white-space:nowrap;
            overflow:hidden;text-overflow:ellipsis}
        .activity-copy small{display:block;font-size:8px;color:#89938a;margin-top:3px}
        .activity-time{font-size:8px;color:#929a92;white-space:nowrap}
        .bill-row{display:flex;align-items:center;gap:9px;padding:11px 13px;
            border-top:1px solid #f0f2ee}
        .bill-avatar{width:28px;height:28px;display:grid;place-items:center;
            flex:none;border-radius:50%;background:#f0eee5;color:#776d50;
            font-size:9px;font-weight:800}
        .bill-copy{flex:1;min-width:0}
        .bill-copy b{display:block;font-size:9px}
        .bill-copy small{display:block;font-size:8px;color:#89938a;margin-top:3px}
        .bill-amount{text-align:right;font-size:9px;font-weight:800;white-space:nowrap}
        .bill-amount small{display:block;font-size:8px;color:#b27c31;margin-top:4px}
        .admin-footer{display:flex;justify-content:space-between;gap:10px;
            border-top:1px solid #e7ebe5;margin-top:18px;padding-top:12px;
            color:#929a92;font-size:8px}
        .mobile-menu{display:none;border:1px solid var(--garis);background:white;
            border-radius:7px;width:33px;height:33px}
        .sidebar-overlay{display:none}
        @keyframes rise{from{opacity:0;transform:translateY(10px)}
            to{opacity:1;transform:translateY(0)}}
        @keyframes drawLine{to{stroke-dashoffset:0}}
        @keyframes fadeIn{to{opacity:1}}
        @keyframes donutIn{from{opacity:.2;transform:rotate(-45deg)}
            to{opacity:1;transform:rotate(0)}}
        @media(min-width:1450px){.admin-content{padding:28px 30px}
            .stat-card{padding:17px}.chart{height:195px}}
        @media(max-width:1050px){.stats{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:800px){
            .admin-sidebar{transform:translateX(-100%)}
            .admin-sidebar.open{transform:translateX(0)}
            .admin-main{margin-left:0}.mobile-menu{display:grid;place-items:center}
            .topbar{height:57px;padding:0 15px}
            .sidebar-overlay.show{display:block;position:fixed;inset:0;
                z-index:35;background:#10251c77}
            .admin-content{padding:19px 15px}
        }
        @media(max-width:620px){
            .page-head{align-items:flex-start;flex-direction:column}
            .date-pill{display:none}
            .welcome{align-items:flex-start;flex-direction:column}
            .panels,.lower{grid-template-columns:1fr}
            .admin-footer{flex-direction:column}
            .top-user .user-label{display:none}
        }
        @media(max-width:370px){
            .stats{gap:7px}.stat-card{padding:10px}
            .stat-value{font-size:18px}.admin-content{padding:15px 10px}
        }
        @media(prefers-reduced-motion:reduce){
            *,*::before,*::after{animation-duration:.01ms!important;
                animation-iteration-count:1!important;transition-duration:.01ms!important}
        }
    </style>
    @stack('styles')

<!-- KUNCI TASKBAR ADMIN - ACUAN BERANDA -->
<style id="kosmanager-admin-topbar-locked">

/* SATU STANDAR TOPBAR UNTUK SEMUA HALAMAN ADMIN */

.admin-main .topbar {
    height: 61px !important;
    min-height: 61px !important;
    width: 100% !important;
    padding: 0 25px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 16px !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 30 !important;
    background: #ffffffed !important;
    border-bottom: 1px solid #e9ede8 !important;
    backdrop-filter: blur(12px) !important;
    box-sizing: border-box !important;
}

.admin-main .topbar-left {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex: 0 1 auto !important;
    min-width: 0 !important;
}

.admin-main .topbar .breadcrumb {
    margin: 0 !important;
    padding: 0 !important;
    color: #89928a !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    white-space: nowrap !important;
}

.admin-main .topbar .breadcrumb b {
    color: #304238 !important;
    font-size: 10px !important;
    font-weight: 800 !important;
}

.admin-main .topbar .dash-search {
    display: block !important;
    width: min(290px, 30vw) !important;
    min-width: 0 !important;
    max-width: 290px !important;
    height: 34px !important;
    flex: 0 1 290px !important;
    margin: 0 !important;
    padding: 0 11px !important;
    border: 1px solid #e7ebe6 !important;
    border-radius: 7px !important;
    outline: none !important;
    background: #fafbf9 !important;
    color: #26332b !important;
    font-family: inherit !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    box-shadow: none !important;
    box-sizing: border-box !important;
}

.admin-main .topbar .dash-search:focus {
    border-color: #6eaa88 !important;
    box-shadow: 0 0 0 3px #4d9b6a16 !important;
}

.admin-main .topbar .top-user {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 9px !important;
    flex: 0 0 auto !important;
    min-width: 0 !important;
    margin: 0 !important;
    font-size: 10px !important;
}

.admin-main .topbar .avatar {
    display: grid !important;
    place-items: center !important;
    width: 31px !important;
    height: 31px !important;
    min-width: 31px !important;
    border-radius: 50% !important;
    background: #eee8d8 !important;
    color: #655b43 !important;
    font-size: 10px !important;
    font-weight: 800 !important;
}

.admin-main .topbar .user-label {
    display: block !important;
    min-width: 0 !important;
    font-size: 10px !important;
}

.admin-main .topbar .user-label b {
    display: block !important;
    color: #26332b !important;
    font-size: 10px !important;
    font-weight: 800 !important;
    white-space: nowrap !important;
}

.admin-main .topbar .user-label small {
    display: block !important;
    margin-top: 2px !important;
    color: #89938b !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    white-space: nowrap !important;
}

.admin-main .topbar .mobile-menu {
    display: none;
    align-items: center !important;
    justify-content: center !important;
    width: 33px !important;
    height: 33px !important;
    min-width: 33px !important;
    padding: 0 !important;
    border: 1px solid #e9ede8 !important;
    border-radius: 7px !important;
    background: #fff !important;
    color: #304238 !important;
    cursor: pointer !important;
}

.admin-main .topbar .mobile-menu svg {
    width: 17px !important;
    height: 17px !important;
}

@media (max-width: 900px) {
    .admin-main .topbar .dash-search {
        width: 190px !important;
        max-width: 190px !important;
    }
}

@media (max-width: 800px) {
    .admin-main .topbar {
        height: 57px !important;
        min-height: 57px !important;
        padding: 0 15px !important;
        gap: 10px !important;
    }

    .admin-main .topbar .mobile-menu {
        display: flex !important;
    }
}

@media (max-width: 650px) {
    .admin-main .topbar {
        gap: 8px !important;
    }

    .admin-main .topbar .dash-search {
        width: 100% !important;
        max-width: none !important;
        flex: 1 1 100px !important;
    }

    .admin-main .topbar .user-label {
        display: none !important;
    }

    .admin-main .topbar .breadcrumb,
    .admin-main .topbar .breadcrumb b {
        font-size: 9px !important;
    }
}

</style>
<!-- AKHIR KUNCI TASKBAR ADMIN -->
</head>
<body>
    @yield('konten')
    @stack('scripts')
</body>
</html>