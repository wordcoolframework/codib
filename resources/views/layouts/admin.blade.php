<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex,nofollow" />
    <title>@yield('title', 'پنل مدیریت') — {{ setting('site_name', 'CODIB') }}</title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}" />
    <style>
        :root { --navy:#0F1E38; --gold:#C5A059; --gray-50:#F7F8FA; --gray-100:#EEF1F5; --gray-200:#DFE4EB; --gray-500:#6B7688; --radius:10px; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:'Vazirmatn',Inter,system-ui,sans-serif; background:var(--gray-50); color:var(--navy); font-size:14px; line-height:1.8; }
        a { color:inherit; text-decoration:none; }
        .admin-shell { display:flex; min-height:100vh; }
        .admin-side { width:240px; flex:none; background:var(--navy); color:#fff; padding:24px 16px; display:flex; flex-direction:column; gap:6px; }
        .admin-brand { font-weight:700; font-size:1.15rem; letter-spacing:.02em; padding:0 10px 18px; }
        .admin-brand span { color:var(--gold); }
        .admin-side .group-label { font-size:.72rem; letter-spacing:.02em; color:rgba(255,255,255,.45); padding:16px 10px 6px; font-weight:600; }
        .admin-side a.nav, .admin-side button.nav { display:block; width:100%; text-align:right; padding:8px 10px; border-radius:8px; color:rgba(255,255,255,.82); font-family:inherit; font-size:.9rem; background:none; border:0; cursor:pointer; }
        .admin-side a.nav:hover, .admin-side a.nav.active { background:rgba(255,255,255,.1); color:#fff; }
        .admin-side button.nav:hover { background:rgba(255,255,255,.1); color:#fff; }
        .admin-main { flex:1; min-width:0; padding:28px 32px; }
        .admin-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; gap:16px; }
        .admin-top h1 { margin:0; font-size:1.4rem; }
        .btn { display:inline-flex; align-items:center; gap:8px; padding:9px 16px; border-radius:8px; border:1px solid var(--gray-200); background:#fff; cursor:pointer; font:inherit; font-weight:600; color:var(--navy); }
        .btn:hover { border-color:var(--gold); color:var(--gold); }
        .btn-gold { background:var(--gold); border-color:var(--gold); color:#fff; }
        .btn-gold:hover { color:#fff; filter:brightness(.95); }
        .btn-danger { color:#B42318; border-color:#F3C7C3; }
        .btn-danger:hover { color:#B42318; border-color:#B42318; }
        .btn-sm { padding:6px 10px; font-size:.8rem; }
        .card { background:#fff; border:1px solid var(--gray-200); border-radius:var(--radius); padding:20px; }
        .alert { padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:.9rem; }
        .alert-success { background:#EAF7EE; color:#1B6E35; border:1px solid #BFE4CB; }
        .alert-error { background:#FDECEA; color:#B42318; border:1px solid #F3C7C3; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:right; padding:10px 12px; border-bottom:1px solid var(--gray-100); vertical-align:top; }
        th { font-size:.78rem; color:var(--gray-500); font-weight:600; white-space:nowrap; }
        .row-actions { display:flex; gap:8px; }
        .field { margin-bottom:16px; }
        .field label { display:block; font-weight:600; margin-bottom:6px; font-size:.85rem; }
        .field input[type=text], .field input[type=email], .field input[type=password], .field input[type=number], .field select, .field textarea {
            width:100%; padding:9px 12px; border:1px solid var(--gray-200); border-radius:8px; font:inherit; background:#fff; color:var(--navy);
        }
        .field input:focus, .field select:focus, .field textarea:focus { outline:none; border-color:var(--gold); }
        .field textarea { min-height:110px; font-family:ui-monospace,Menlo,monospace; font-size:.82rem; line-height:1.7; }
        .field .hint { color:var(--gray-500); font-size:.78rem; margin-top:4px; }
        .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .ltr { direction:ltr; text-align:left; }
        .badge { display:inline-block; padding:2px 10px; border-radius:999px; font-size:.75rem; background:var(--gray-100); }
        .pagination { margin-top:16px; }
        .admin-pagination { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-top:16px; }
        .pagination-info { color:var(--gray-500); font-size:.82rem; }
        .pagination-links { display:flex; align-items:center; gap:6px; flex-wrap:wrap; }
        .page-btn {
            display:inline-flex; align-items:center; justify-content:center;
            min-width:34px; height:34px; padding:0 10px; border-radius:8px;
            border:1px solid var(--gray-200); background:#fff; color:var(--navy);
            font-size:.82rem; font-weight:600; line-height:1; white-space:nowrap;
        }
        a.page-btn:hover { border-color:var(--gold); color:var(--gold); }
        .page-btn.active { background:var(--navy); border-color:var(--navy); color:#fff; }
        .page-btn.disabled { color:var(--gray-500); opacity:.55; cursor:default; }
        .stat-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px; }
        .stat-card strong { display:block; font-size:1.8rem; margin-bottom:4px; letter-spacing:.02em; }
        .stat-card span { color:var(--gray-500); }
        .rep-rows { display:flex; flex-direction:column; gap:8px; margin-bottom:10px; }
        .rep-row { display:flex; flex-wrap:wrap; gap:8px; align-items:flex-start; padding:10px; border:1px solid var(--gray-200); border-radius:10px; background:#FAFBFC; }
        .rep-row input, .rep-row textarea { flex:1 1 180px; min-width:0; }
        .field .rep-row input[type=text], .field .rep-row textarea { width:auto; flex:1 1 180px; }
        .field .rep-row textarea { min-height:64px; font-family:inherit; font-size:.86rem; line-height:1.8; }
        .rep-del { flex:0 0 auto; width:32px; height:32px; border:1px solid var(--gray-200); background:#fff; border-radius:8px; cursor:pointer; font-size:1.15rem; line-height:1; color:#B42318; }
        .rep-del:hover { background:#FDECEA; border-color:#F3C7C3; }
        .rep-add { margin-top:2px; padding:8px 14px; border:1px dashed var(--gold); background:#FFFAF0; color:#8A6100; border-radius:8px; cursor:pointer; font-weight:600; font-size:.85rem; font-family:inherit; }
        .rep-add:hover { background:#FFF3D6; }
        .cs-block { border:1px solid var(--gray-200); border-radius:12px; padding:14px 16px; margin-bottom:14px; }
        .cs-block h3 { margin:0 0 10px; font-size:.95rem; }
        .cs-sub { font-size:.8rem; color:var(--gray-500); margin:10px 0 4px; font-weight:600; }
        .field .cs-block .rep-row { background:#fff; }
        @media (max-width:900px){ .admin-shell{flex-direction:column} .admin-side{width:100%} .stat-grid{grid-template-columns:1fr 1fr} .grid-2{grid-template-columns:1fr} }
    </style>
</head>
<body>
@yield('body')
</body>
</html>
