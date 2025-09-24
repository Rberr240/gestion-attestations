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
 Schema::create('etudiants', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id')->unique();
$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

    $table->string('nom');
    $table->string('prenom');
    $table->string('cne')->unique();
    $table->string('cin')->unique();
    $table->date('date_naissance');
    $table->string('filiere');
    $table->string('email')->unique();
    $table->string('image')->nullable();
    $table->string('releve')->nullable();
    $table->string('niveaux');
    $table->timestamps();
});

}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
