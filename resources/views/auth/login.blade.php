<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; color: #333; margin: 0; }
        .container { max-width: 420px; margin: 80px auto; padding: 24px; background: #fff; border-radius: 12px; box-shadow: 0 14px 35px rgba(0,0,0,.08); }
        h1 { margin-bottom: 16px; font-size: 24px; }
        .field { margin-bottom: 16px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #d2d6dc; border-radius: 8px; }
        button { width: 100%; background: #3b82f6; border: none; color: #fff; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        button:hover { background: #2563eb; }
        .alert { background: #fee2e2; color: #b91c1c; padding: 10px 12px; border-radius: 8px; margin-bottom: 16px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Admin Login</h1>

    @if($errors->any())
        <div class="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>
        <button type="submit">Sign In</button>
    </form>
</div>
</body>
</html>
