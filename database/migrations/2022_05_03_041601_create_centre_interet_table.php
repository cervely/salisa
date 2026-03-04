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
        Schema::create('centre_interet', function (Blueprint $table) {
            $table->increments('id_ci');
            $table->string('label_ci');
            $table->Integer('id')->unsigned()->nullable();
            $table->foreign('id')
            ->references('id')
            ->on('user')
            ->onDelete('cascade');
            $table->timestamp('dateAjout_ci');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('centre_interet');
    }
};
