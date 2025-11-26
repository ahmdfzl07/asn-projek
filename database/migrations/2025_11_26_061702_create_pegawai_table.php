<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePegawaiTable extends Migration
{
    public function up()
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('jabatan');
            $table->string('nip')->unique();
            $table->string('ttl');
            $table->string('pendidikan');
            $table->string('pangkat');
            $table->date('tmt_casn')->nullable();
            $table->date('tmt_asn')->nullable();
            $table->string('golongan');
            $table->string('gaji');
            $table->string('unit_kerja');
            $table->string('instansi');
            $table->string('kedudukan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pegawai');
    }
}
