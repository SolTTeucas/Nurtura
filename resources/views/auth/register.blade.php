<!doctype html>
<html><head><meta charset="utf-8"><title>Register (placeholder)</title></head>
<body>
<h1>Daftar</h1>
@if ($errors->any())<p style="color:red">{{ $errors->first() }}</p>@endif
<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama" required><br>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password (min 8)" required><br>
    <input type="password" name="password_confirmation" placeholder="Ulangi password" required><br>
    <button type="submit">Daftar</button>
</form>
<a href="/login">Sudah punya akun? Masuk</a>
</body></html>