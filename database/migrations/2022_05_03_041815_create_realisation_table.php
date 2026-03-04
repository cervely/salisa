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
        Schema::create('realisation', function (Blueprint $table) {
            $table->increments('id_realisation');
            $table->string('label_realisation');
            $table->text('desc_realisation');
            $table->string('lien_realisation');
            $table->Integer('id')->unsigned()->nullable();
            $table->foreign('id')
            ->references('id')
            ->on('user')
            ->onDelete('cascade');
            $table->timestamp('dateAjout_realisation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('realisation');
    }
};
