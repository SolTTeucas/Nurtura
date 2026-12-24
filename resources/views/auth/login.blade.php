<!doctype html>
<html><head><meta charset="utf-8"><title>Login (placeholder)</title></head>
<body>
<h1>Login</h1>
@if ($errors->any())<p style="color:red">{{ $errors->first() }}</p>@endif
<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <label><input type="checkbox" name="remember"> Ingat saya</label><br>
    <button type="submit">Masuk</button>
</form>
<a href="/register">Daftar</a>
</body></html>