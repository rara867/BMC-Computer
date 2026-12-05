<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin - BMC Computer</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body class="login"><form method="post" action="{{ route('login') }}" class="f">@csrf
<a class="logo" style="color:var(--navy);display:block;margin-bottom:14px" href="{{ route('home') }}"><b>BMC</b>Computer</a>
<h2 style="color:var(--navy)">Login Admin</h2><p style="color:var(--mut)">Masuk untuk mengelola website.</p>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>@error('email')<div class="err">{{ $message }}</div>@enderror
<label>Password</label><input type="password" name="password" required>@error('password')<div class="err">{{ $message }}</div>@enderror
<label style="font-weight:400"><input type="checkbox" name="remember" value="1" style="width:auto"> Ingat saya</label>
<button class="btn" style="width:100%;margin-top:16px">Masuk</button>
</form></body></html>
