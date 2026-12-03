<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') · RSVP</title>
    <style>
        :root{--navy:#1E3560;--mist:#EEF3F9;--line:#D5DFEC;--ink:#26364D;--muted:#5F6F88}
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--mist);color:var(--ink)}
        .wrap{max-width:1100px;margin:0 auto;padding:1.5rem 1rem 4rem}
        header.bar{display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;margin-bottom:1.5rem}
        h1{margin:0;font-size:1.4rem;color:var(--navy)}
        .btn{display:inline-block;background:var(--navy);color:#fff;border:0;padding:.55rem 1rem;border-radius:8px;font:600 .85rem inherit;cursor:pointer;text-decoration:none}
        .btn.ghost{background:#fff;color:var(--navy);border:1px solid var(--line)}
        .btn.danger{background:#B3261E}
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.8rem;margin-bottom:1.5rem}
        .stat{background:#fff;border:1px solid var(--line);border-radius:12px;padding:1rem}
        .stat b{display:block;font-size:1.9rem;color:var(--navy)}
        .stat span{font-size:.8rem;color:var(--muted)}
        .flash{background:#E5F4E8;border:1px solid #B7DDBE;color:#1E5B2B;padding:.7rem 1rem;border-radius:8px;margin-bottom:1rem}
        .err{background:#FDECEC;border:1px solid #F0B4B4;color:#8A1F1F;padding:.7rem 1rem;border-radius:8px;margin-bottom:1rem}
        .scroll{overflow-x:auto;background:#fff;border:1px solid var(--line);border-radius:12px}
        table{border-collapse:collapse;width:100%;min-width:760px}
        th,td{padding:.7rem .8rem;text-align:left;border-bottom:1px solid var(--line);vertical-align:top;font-size:.9rem}
        th{background:#F5F8FC;color:var(--navy);font-size:.78rem;text-transform:uppercase;letter-spacing:.06em}
        tr:last-child td{border-bottom:0}
        .tag{display:inline-block;padding:.12rem .55rem;border-radius:999px;font-size:.75rem;font-weight:600}
        .tag.yes{background:#E1F1E5;color:#1E5B2B}.tag.no{background:#F6E3E1;color:#8A1F1F}
        .actions{display:flex;gap:.4rem;white-space:nowrap}
        .actions form{margin:0}
        .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:1.5rem;max-width:520px;margin:0 auto}
        label{display:block;font-weight:600;font-size:.85rem;margin:.9rem 0 .3rem}
        input,select,textarea{width:100%;padding:.65rem .8rem;border:1px solid var(--line);border-radius:8px;font:inherit}
        .empty{padding:2rem;text-align:center;color:var(--muted)}
    </style>
</head>
<body>
<div class="wrap">
    @yield('content')
</div>
</body>
</html>
