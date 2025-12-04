<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data ASN Pemerintah Kota Tangerang Selatan - MyASN</title>

  <style>
    body {
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #e0f2fe, #f8fafc);
      margin: 0;
      padding: 15px;
      display: flex;
      flex-direction: column;
      align-items: center;
      box-sizing: border-box;
    }

    .container {
      background: #fff;
      width: 100%;
      max-width: 420px;
      margin-top: 20px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      text-align: left;
      box-sizing: border-box;
    }

    .logo {
      display: flex;
      justify-content: center;
      margin-bottom: 10px;
    }

    .logo img {
      width: 100px;
      max-width: 100%;
      height: auto;
    }

    h2 {
      text-align: center;
      font-size: 18px;
      font-weight: 600;
      color: #111;
      margin-bottom: 25px;
      word-wrap: break-word;
    }

    .hasil {
      font-weight: 600;
      color: #1e40af;
      margin-bottom: 10px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 15px;
    }

    td {
      padding: 6px 4px;
      vertical-align: top;
      font-size: 14px;
      word-break: break-word;
    }

    td:first-child {
      width: 130px;
      font-weight: 500;
      color: #111;
    }

    td:last-child {
      color: #333;
    }

    .catatan {
      font-size: 12px;
      color: #6b7280;
      margin-top: 10px;
      text-align: justify;
    }

    .catatan strong {
      color: #ef4444;
    }

    hr {
      border: none;
      border-top: 1px dashed #ccc;
      margin: 25px 0;
    }

    .logout {
      margin-top: 15px;
      display: block;
      text-align: center;
      background: #2563eb;
      color: white;
      text-decoration: none;
      padding: 10px;
      border-radius: 6px;
      width: 100%;
      max-width: 200px;
      margin-left: auto;
      margin-right: auto;
      transition: background 0.3s;
      font-size: 14px;
    }

    .logout:hover {
      background: #1e3a8a;
    }

    /* 🔹 Tambahan untuk layar HP */
    @media (max-width: 480px) {
      body {
        padding: 10px;
      }
      .container {
        padding: 15px;
      }
      td:first-child {
        width: 110px;
      }
      h2 {
        font-size: 16px;
      }
    }
  </style>
</head>

<body>
  <div class="container" id="dataContainer">
    <div class="logo">
      <img src="/logo.png" alt="Logo MyASN">
    </div>

    <h2>Data ASN Berdasarkan NIP</h2>

    <p class="hasil">Hasil Data:</p>

    <table id="dataTable">
        <tbody>
        <tr><td>Nama</td><td>: {{ Auth::guard('pegawai')->user()->nama }}</td></tr>
        <tr><td>Jabatan</td><td>: {{ Auth::guard('pegawai')->user()->jabatan }}</td></tr>
        <tr><td>NIP</td><td>: {{ Auth::guard('pegawai')->user()->nip }}</td></tr>
        <tr><td>Tempat/Tanggal Lahir</td><td>: {{ Auth::guard('pegawai')->user()->ttl }}</td></tr>
        <tr><td>Pendidikan Terakhir</td><td>: {{ Auth::guard('pegawai')->user()->pendidikan }}</td></tr>
        <tr><td>Pangkat/Golongan</td><td>: {{ Auth::guard('pegawai')->user()->pangkat }}</td></tr>
        <tr><td>TMT CASN</td><td>: {{ Auth::guard('pegawai')->user()->tmt_casn ? Auth::guard('pegawai')->user()->tmt_casn->format('d-m-Y') : '-' }}</td></tr>
        <tr><td>TMT ASN</td><td>: {{ Auth::guard('pegawai')->user()->tmt_asn ? Auth::guard('pegawai')->user()->tmt_asn->format('d-m-Y') : '-' }}</td></tr>
        <tr><td>Golongan</td><td>: {{ Auth::guard('pegawai')->user()->golongan }}</td></tr>
        <tr><td>Gaji Pokok</td><td>: Rp. {{ number_format(Auth::guard('pegawai')->user()->gaji, 0, ',', '.') }},-</td></tr>
        <tr><td>Unit Kerja</td><td>: {{ Auth::guard('pegawai')->user()->unit_kerja }}</td></tr>
        <tr><td>Instansi Kerja</td><td>: {{ Auth::guard('pegawai')->user()->instansi }}</td></tr>
        <tr><td>Kedudukan ASN</td><td>: {{ Auth::guard('pegawai')->user()->kedudukan }}</td></tr>
      </tbody></table>

    <p class="catatan"><strong>*Catatan:</strong> Jika data tidak sesuai, harap hubungi BKD atau Biro Kepegawaian dengan membawa dokumen otentik.</p>

   <form action="{{ route('pegawai.logout') }}" method="POST" style="text-align:center; margin-top:15px;">
    @csrf
    <button type="submit" class="logout">Keluar</button>
</form>
  </div>
</body>
</html>
