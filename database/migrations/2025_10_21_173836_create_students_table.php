<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('nisn')->unique();
        $table->string('email')->unique();
        $table->string('school_origin');
        $table->timestamps();
        $table->softDeletes();
        $table->enum('status', ['pending','approved','rejected'])->default('pending');
    });
}

public function down()
{
    Schema::table('students', function (Blueprint $table) {
        $table->dropColumn([
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'email',
            'no_hp'
        ]);
    });
}
}