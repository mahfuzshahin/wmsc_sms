<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('hall_id')->nullable();
            $table->string('st_roll')->nullable();
            $table->string('reg_no')->nullable();
            $table->integer('sem_id')->nullable();
            $table->string('st_gender')->nullable();
            $table->string('st_mobile')->nullable();
            $table->string('st_txn')->nullable();
            $table->string('batch')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('st_status')->nullable();
            $table->integer('completed_semester')->nullable();
            $table->string('cgpa')->nullable();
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
        Schema::dropIfExists('students');
    }
}