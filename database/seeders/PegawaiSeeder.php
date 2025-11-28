<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserPegawai;
use Illuminate\Support\Facades\Hash;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pegawaiData = [
            [
                'nama' => 'Diana Sibarani, S.E',
                'jabatan' => 'Staf Perizinan',
                'nip' => '199312142025022003',
                'ttl' => 'Jakarta, 14 Desember 1993',
                'pendidikan' => 'S-1 Ekonomi',
                'pangkat' => 'Penata Tingkat I / III/d',
                'tmt_casn' => '2025-02-24',
                'tmt_asn' => null,
                'golongan' => 'III/d',
                'gaji' => 12370000,
                'unit_kerja' => 'DPMPTSP',
                'instansi' => 'Pemerintah Kota Tangerang Selatan',
                'kedudukan' => 'Aktif',
                'password' => Hash::make('diana1993'),
            ],
            [
                'nama' => 'Bagus Sativa Putra, S.E',
                'jabatan' => 'Staf Pengelolaan Data dan Advokasi',
                'nip' => '198610162025021001',
                'ttl' => 'Jakarta, 16 Oktober 1986',
                'pendidikan' => 'S-1 Ekonomi',
                'pangkat' => 'Penata Tingkat I / III/d',
                'tmt_casn' => '2025-02-24',
                'tmt_asn' => null,
                'golongan' => 'III/d',
                'gaji' => 16000000,
                'unit_kerja' => 'DPMPTSP',
                'instansi' => 'Pemerintah Kota Tangerang Selatan',
                'kedudukan' => 'Aktif',
                'password' => Hash::make('bagus1986'),
            ],
            [
                'nama' => 'Andih, S.M',
                'jabatan' => 'Admin DPMPTSP',
                'nip' => '199202062024101001',
                'ttl' => 'Jakarta, 06 Februari 1992',
                'pendidikan' => 'S-1 Manajemen',
                'pangkat' => 'Penata Tingkat I / IV/b',
                'tmt_casn' => '2024-10-28',
                'tmt_asn' => null,
                'golongan' => 'IV/b',
                'gaji' => 29286000,
                'unit_kerja' => 'DPMPTSP',
                'instansi' => 'Pemerintah Kota Tangerang Selatan',
                'kedudukan' => 'Aktif',
                'password' => Hash::make('andih1992'),
            ],
            [
                'nama' => 'Fadila Dwi Indriani',
                'jabatan' => 'Staf DPMPTSP',
                'nip' => '200603252025032002',
                'ttl' => 'Tangerang, 25 Maret 2006',
                'pendidikan' => 'SMK Seni Broadcasting dan Film',
                'pangkat' => 'Pembina Utama Madya / IV/d',
                'tmt_casn' => '2025-03-27',
                'tmt_asn' => null,
                'golongan' => 'IV/d',
                'gaji' => 16000000,
                'unit_kerja' => 'DPMPTSP',
                'instansi' => 'Pemerintah Kota Tangerang Selatan',
                'kedudukan' => 'Aktif',
                'password' => Hash::make('fadila2006'),
            ],
        ];

        foreach ($pegawaiData as $data) {
            UserPegawai::create($data);
        }
    }
}
