<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDocumentsTable extends Migration
{
    public function up()
{
    Schema::create('documents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->string('kk')->nullable();          // Kartu Keluarga
        $table->string('akte')->nullable();        // Akte Lahir
        $table->string('ijazah')->nullable();      // Ijazah SMP
        $table->string('foto')->nullable();        // Pas Foto
        $table->boolean('is_verified')->default(false);
        $table->timestamps();
    });
}
}
