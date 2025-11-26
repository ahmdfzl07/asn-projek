<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserPegawai extends Authenticatable
{
    use Notifiable;

    protected $table = 'pegawai';
    protected $fillable = [
        'nama','nip','password','jabatan','ttl','pendidikan','pangkat',
        'tmt_casn','tmt_asn','golongan','gaji','unit_kerja','instansi','kedudukan'
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'tmt_casn' => 'date',
        'tmt_asn' => 'date',
    ];
}
