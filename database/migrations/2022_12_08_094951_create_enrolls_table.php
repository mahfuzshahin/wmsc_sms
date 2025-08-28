<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnrollsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enrolls', function (Blueprint $table) {
            $table->id();
            $table->integer('st_id');
            $table->string('st_roll')->nullable();
            $table->integer('o_id');
            $table->integer('t_id');
            $table->integer('tr_id')->nullable();
            $table->decimal('marks_incourse', 10,2)->nullable();
            $table->decimal('marks_mid', 10,2)->nullable();
            $table->decimal('class_test', 10,2)->nullable();
            $table->decimal('attendance', 10,2)->nullable();
            $table->decimal('assignment', 10,2)->nullable();
            $table->decimal('presentation', 10,2)->nullable();
            $table->decimal('quiz', 10,2)->nullable();
            $table->string('present_status')->nullable();
            $table->decimal('marks_final', 10,2)->nullable();
            $table->decimal('marks_total', 10,2)->nullable();
            $table->decimal('grade_point', 10,2)->nullable();
            $table->string('grade_letter')->nullable();
            $table->boolean('teaching_evaluation')->default(0);
            $table->string('en_status')->nullable();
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
        Schema::dropIfExists('enrolls');
    }
}