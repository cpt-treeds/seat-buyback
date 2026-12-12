<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Buyback')</title>
    <style>
        body{margin:0;background:#101820;color:#e8eef2;font:15px/1.5 system-ui,sans-serif}
        .wrap{max-width:1100px;margin:36px auto;padding:0 20px}
        .panel{background:#192630;border:1px solid #2b414e;border-radius:12px;padding:22px;margin:16px 0}
        input,select,textarea{box-sizing:border-box;width:100%;background:#0d151b;color:#f4f7f9;border:1px solid #3b5360;border-radius:7px;padding:12px}
        textarea{min-height:220px;font-family:ui-monospace,monospace}
        label{display:block;margin:14px 0 6px;color:#b9c9d2}
        button{background:#25a879;color:#07150f;border:0;border-radius:7px;padding:11px 18px;font-weight:700;cursor:pointer}
        a{color:#5dd9ae}.muted{color:#9db0bb}.big{font-size:28px;font-weight:700}.error{color:#ff9b9b}.success{color:#77e2b6}
        table{width:100%;border-collapse:collapse}td,th{text-align:left;padding:10px;border-bottom:1px solid #30434e}
        .row{display:flex;gap:18px;flex-wrap:wrap}.row>div{flex:1;min-width:220px}
    </style>
</head>
<body><main class="wrap">
    <p><a href="{{ route('buyback.index') }}">← Buyback</a></p>
    @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="panel error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @yield('content')
</main></body></html>
