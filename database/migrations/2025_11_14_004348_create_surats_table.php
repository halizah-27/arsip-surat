<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();


            $table->string('no_agenda_sium')->nullable();
            $table->string('nomor_surat')->nullable();
            $table->text('hal')->nullable();
            $table->date('tanggal_diterima');
            $table->text('isi_disposisi')->nullable();
            $table->string('status')->nullable();
            $table->string('jenis_surat')->nullable();
            $table->string('pengirim')->nullable();
            $table->string('tujuan')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('file_surat')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
