<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login ASN</title>

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f3f4f6;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 40px 50px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      width: 350px;
    }
    .logo {
      width: 100px;
      margin-bottom: 20px;
    }
    h1 {
      font-size: 18px;
      color: #1e40af;
      margin-bottom: 25px;
    }
    input {
      width: 100%;
      padding: 10px 15px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 15px;
    }
    button {
      width: 100%;
      background: #2563eb;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: background 0.3s;
    }
    button:hover {
      background: #1e3a8a;
    }
    .error {
      color: red;
      margin-top: 10px;
      font-size: 13px;
    }
  </style>
</head>

<body>
  <div class="container">
    <img src="{{ asset('logo.png') }}" alt="Logo MyASN" class="logo">
    <h1>Login ASN Berdasarkan NIP</h1>
    <form id="loginForm" action="{{ route('pegawai.login.process') }}" method="POST">
      @csrf
      <input type="text" id="nip" name="nip" placeholder="Masukkan NIP" value="{{ old('nip') }}" required="">
      <input type="password" id="password" name="password" placeholder="Masukkan Password" required="">
      <button style="width: 100%;" type="submit">Login</button>
      <div class="error" id="errorMsg">
        @if(session('error'))
          {{ session('error') }}
        @endif
        @error('nip') {{ $message }} @enderror
        @error('password') {{ $message }} @enderror
      </div>
    </form>
  </div>
</body>
</html>
