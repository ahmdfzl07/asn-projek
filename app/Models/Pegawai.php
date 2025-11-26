<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';

    protected $fillable = [
        'nama', 'jabatan', 'nip', 'ttl', 'pendidikan', 'pangkat',
        'tmt_casn', 'tmt_asn', 'golongan', 'gaji', 'unit_kerja',
        'instansi', 'kedudukan'
    ];
}
