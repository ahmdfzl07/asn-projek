<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard ASN')</title>

  {{-- FONT AWESOME --}}
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: #f3f4f6;
      display: flex;
    }

    .sidebar {
      width: 220px;
      background: #1f2937;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      padding-top: 20px;
      color: white;
    }

    .sidebar h2 {
      text-align: center;
      font-size: 20px;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 20px;
      color: #d1d5db;
      text-decoration: none;
      font-size: 15px;
      margin-bottom: 5px;
      transition: .2s;
    }

    .sidebar a:hover {
      background: #374151;
      color: white;
    }

    .navbar {
      background: #2563eb;
      padding: 16px;
      color: white;
      position: fixed;
      left: 220px;
      right: 0;
      top: 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 100;
    }

    .logout-btn {
      background: white;
      color: #2563eb;
      padding: 7px 15px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
    }

    .content {
      margin-left: 220px;
      margin-top: 70px;
      padding: 25px;
      width: 100%;
    }

    .card, .form-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #d1d5db;
      border-radius: 6px;
      font-size: 14px;
    }

    .btn-submit {
      margin-top: 20px;
      width: 100%;
      background: #2563eb;
      border: none;
      padding: 12px;
      color: white;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .note {
      margin-top: 10px;
      color: red;
      font-size: 13px;
    }

    /* ================= TOAST ================= */
    .toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      min-width: 260px;
      padding: 14px 18px;
      border-radius: 8px;
      color: white;
      font-size: 14px;
      z-index: 9999;
      animation: slideIn 0.4s ease,
                 fadeOut 0.4s ease 3.4s forwards;
      box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    }

    .toast.success {
      background: #16a34a;
    }

    .toast.error {
      background: #dc2626;
    }

    @keyframes slideIn {
      from {
        transform: translateX(120%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes fadeOut {
      to {
        transform: translateX(120%);
        opacity: 0;
      }
    }
  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <div class="sidebar">
    <h2>MENU</h2>

    <a href="{{ route('dashboard') }}">
      <i class="fas fa-house"></i> Dashboard
    </a>

    <a href="{{ route('admin.users.index') }}">
      <i class="fas fa-users"></i> Kelola User
    </a>

    <a href="{{ route('pegawai.index') }}">
      <i class="fas fa-id-card"></i> Data Pegawai
    </a>

    <a href="{{ route('pegawai.akun.index') }}">
      <i class="fas fa-chart-bar"></i> Akun Pegawai
    </a>

    <a href="#">
      <i class="fas fa-gear"></i> Pengaturan
    </a>
  </div>

  <!-- NAVBAR -->
  <div class="navbar">
    <span>
      <i class="fas fa-gauge"></i>
      @yield('navbar-title', 'Dashboard ASN')
    </span>

    <form action="{{ route('admin.logout') }}" method="POST">
      @csrf
      <button class="logout-btn">
        <i class="fas fa-right-from-bracket"></i> Logout
      </button>
    </form>
  </div>

  <!-- CONTENT -->
  <div class="content">
    @yield('content')
  </div>

  {{-- ===== TOAST NOTIFICATION ===== --}}
  @if(session('success'))
    <div class="toast success">
       {{ session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="toast error">
       {{ $errors->first() }}
    </div>
  @endif

</body>
</html>
