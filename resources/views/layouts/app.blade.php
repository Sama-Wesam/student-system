<!doctype html>
<html lang="ar" dir="rtl" x-data="{dark: localStorage.getItem('dark')==='1'}"
      x-init="document.documentElement.classList.toggle('dark', dark)">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>نظام إدارة الطلاب</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
  <style>
    .dark body{background:#0f172a;color:#e2e8f0}
    .dark .card{background:#0b1220;color:#e2e8f0;border-color:#0b1220}
    .nav-link.active{background:#e2e8f0}.dark .nav-link.active{background:#1e293b;color:#fff}
  </style>
  @livewireStyles
</head>
<body class="py-3">
  <nav class="container mb-3 d-flex justify-content-between align-items-center">
    <ul class="nav gap-1">
      <li class="nav-item"><a class="nav-link {{ request()->routeIs('students')?'active':'' }}" href="{{ route('students') }}">الطلاب</a></li>
      <li class="nav-item"><a class="nav-link {{ request()->routeIs('att')?'active':'' }}" href="{{ route('att') }}">التأخير/الغياب</a></li>
      <li class="nav-item"><a class="nav-link {{ request()->routeIs('beh')?'active':'' }}" href="{{ route('beh') }}">المخالفات</a></li>
      <li class="nav-item"><a class="nav-link {{ request()->routeIs('noti')?'active':'' }}" href="{{ route('noti') }}">الإشعارات/التقارير</a></li>
    </ul>
    <button class="btn btn-sm btn-secondary"
      @click="dark=!dark; localStorage.setItem('dark', dark?'1':'0'); document.documentElement.classList.toggle('dark', dark)">
      <span x-text="dark?'نهاري':'ليلي'"></span>
    </button>
  </nav>

  <div class="container">@yield('content')</div>

  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  @livewireScripts
</body>
</html>