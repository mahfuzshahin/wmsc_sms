<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->integer('sem_id');
            $table->integer('c_id');
            $table->integer('t_id');
            $table->integer('seat_limit')->nullable();
            $table->date('offer_close_date')->nullable();
            $table->integer('incourse_sub')->nullable();
            $table->integer('incourse_ap')->nullable();
            $table->integer('final_sub')->nullable();
            $table->integer('final_ap')->nullable();
            $table->integer('grade_sheet')->nullable();
            $table->string('o_day')->nullable();
            $table->time('o_time')->nullable();
            $table->string('section')->nullable();
            $table->string('course_outline')->nullable();
            $table->string('o_status')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('offers');
    }
}