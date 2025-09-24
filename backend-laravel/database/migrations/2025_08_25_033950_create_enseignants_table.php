<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('enseignants', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id')->unique(); // relation avec users
        $table->string('nom');
        $table->string('prenom');
        $table->string('cin')->unique();
        $table->string('doti')->unique();
        $table->string('grade');
        $table->string('departement');
        $table->string('gmail')->unique()->nullable();
        $table->string('image')->nullable();
        $table->timestamps();

        // clé étrangère vers users
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enseignants');
    }
};
