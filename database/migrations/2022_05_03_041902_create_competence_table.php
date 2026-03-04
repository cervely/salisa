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
        Schema::create('competence', function (Blueprint $table) {
            $table->increments('id_competence');
            $table->string('label_competence');
            $table->string('niveau_competence');
            $table->Integer('id')->unsigned()->nullable();
            $table->foreign('id')
            ->references('id')
            ->on('user')
            ->onDelete('cascade');
            $table->timestamp('dateAjout_competences');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('competence');
    }
};
