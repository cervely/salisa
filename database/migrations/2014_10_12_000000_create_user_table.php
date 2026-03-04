<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user', function (Blueprint $table) {
            $table->increments('id');
            $table->string('image');
            $table->string('civilite');
            $table->string('nom');
            $table->string('prenom');
            $table->string('ddn');
            $table->string('tel');
            $table->string('nationalite');
            $table->string('adr');
            $table->string('pseudo');
            $table->string('email')->unique();
            $table->string('cleUnique');
            $table->string('password');
            $table->rememberToken();
            $table->timestamp('dateAjout');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user');
    }
};
