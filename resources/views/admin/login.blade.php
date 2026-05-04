<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - NBA League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #0d0d0d; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; }
        .login-box { background: #1a1a1a; border: 1px solid #333; border-top: 4px solid #f47c20; border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 420px; }
        .login-box h2 { color: #f47c20; font-weight: 900; text-transform: uppercase; text-align: center; margin-bottom: .5rem; }
        .login-box p { color: #888; text-align: center; margin-bottom: 2rem; font-size: .9rem; }
        .form-control, .form-control:focus { background: #111; border: 1px solid #444; color: #fff; border-radius: 8px; }
        .form-control:focus { border-color: #f47c20; box-shadow: 0 0 0 .2rem rgba(244,124,32,.2); }
        .form-label { color: #ccc; font-weight: 600; }
        .btn-login { background: #f47c20; color: #000; font-weight: 700; border: none; border-radius: 30px; width: 100%; padding: .75rem; font-size: 1rem; transition: background .2s; }
        .btn-login:hover { background: #e06010; }
        .alert-danger { background: #3a1a1a; border-color: #6a2d2d; color: #cf6f6f; border-radius: 8px; }
        .ball-icon { text-align: center; font-size: 3rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="login-box">
    <div class="ball-icon">🏀</div>
    <h2>Admin Panel</h2>
    <p>NBA League Management</p>
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="nba@gmail.com" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-login">Login</button>
    </form>
</div>
</body>
</html>
