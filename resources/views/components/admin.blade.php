@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $title }} | Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('admin.css') }}?v={{ filemtime(public_path('admin.css')) }}">
</head>
<body @guest class="signed-out" @endguest>
@auth
  <header class="bar">
    <strong>Dashboard</strong>
    <nav aria-label="Dashboard">
      <a href="{{ route('content') }}" @if (request()->routeIs('content')) aria-current="page" @endif>Content</a>
      <a href="{{ route('projects.index') }}" @if (request()->routeIs('projects.*')) aria-current="page" @endif>Projects</a>
      <a href="{{ route('account') }}" @if (request()->routeIs('account')) aria-current="page" @endif>Account</a>
    </nav>
    <a href="{{ route('home') }}" target="_blank">View site ↗</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="plain">Log out</button></form>
  </header>
@endauth
  <main>
    <h1>{{ $title }}</h1>
    @if (session('status'))
      <p class="note ok" role="status">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
      <div class="note bad" role="alert">@foreach ($errors->all() as $message)<div>{{ $message }}</div>@endforeach</div>
    @endif
    {{ $slot }}
  </main>
</body>
</html>
