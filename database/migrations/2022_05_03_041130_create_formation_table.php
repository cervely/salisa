<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('formation', function (Blueprint $table) {
            $table->increments('id_formation');
            $table->string('label_formation');
            $table->string('ecole_formation');
            $table->string('ville_formation');
            $table->string('pays_formation');
            $table->string('anneeDebut_formation');
            $table->string('anneeFin_formation');
            $table->Integer('id')->unsigned()->nullable();
            $table->foreign('id')
            ->references('id')
            ->on('user')
            ->onDelete('cascade');
            $table->timestamp('dateAjout_formation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('formation');
    }
};
