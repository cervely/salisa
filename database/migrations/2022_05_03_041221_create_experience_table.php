<?php

use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experience', function (Blueprint $table) {
            $table->increments('id_experience');
            $table->string('label_experience');
            $table->string('type_experience');
            $table->string('dateDebut_experience');
            $table->string('dateFin_experience');
            $table->string('ville_experience');
            $table->string('pays_experience');
            $table->text('contenu_experience');
            $table->Integer('id')->unsigned()->nullable();
            $table->foreign('id')
            ->references('id')
            ->on('user')
            ->onDelete('cascade');
            $table->timestamp('dateAjout_experience');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('experience');
    }
};
