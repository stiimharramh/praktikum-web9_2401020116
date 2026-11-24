
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Praktikum</title>
</head>
<body>

    <h2>Login Praktikum</h2>

    @if ($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <p>
            <label>Email</label>
            <input type="email" name="email"
                   value="{{ old('email') }}" required>
        </p>

        <p>
            <label>Kata sandi</label>
            <input type="password" name="password" required>
        </p>

        <button type="submit">Masuk</button>
    </form>

</body>
</html>
