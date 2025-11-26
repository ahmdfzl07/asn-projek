<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login ASN</title>

  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f3f4f6;
      font-family: "Poppins", sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background: white;
      width: 370px;
      padding: 35px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.15);
      text-align: center;
    }

    .login-logo img {
      width: 120px;
      margin-bottom: 10px;
    }

    h3 {
      margin-bottom: 25px;
      font-size: 18px;
      color: #1f2d3d;
      font-weight: 600;
    }

    .form-control {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      font-size: 14px;
    }

    .btn-login {
      width: 100%;
      padding: 12px;
      background: #2563eb;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 15px;
      cursor: pointer;
    }
  </style>
</head>

<body>

  <div class="login-container">
    
    <div class="login-logo">
      <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/0b/Logo_BKN_%282022%29.svg/2560px-Logo_BKN_%282022%29.svg.png" alt="Logo">
    </div>

    <h3>Login Admin Berdasarkan Username</h3>

    @if(session('error'))
      <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('admin.login.process') }}" method="POST">
      @csrf
      <input type="text" name="username" class="form-control" placeholder="Masukkan Username" value="{{ old('username') }}">
      @error('username')
        <p style="color:red;">{{ $message }}</p>
      @enderror

      <input type="password" name="password" class="form-control" placeholder="Masukkan Password">
      @error('password')
        <p style="color:red;">{{ $message }}</p>
      @enderror

      <button class="btn-login" type="submit">Login</button>
    </form>

  </div>

</body>
</html>
