<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSemestersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->string('sem_name');
            $table->integer('sem_year')->nullable();
            $table->integer('payment_scheme_id')->nullable();
            $table->integer('batch')->nullable();
            $table->string('sem_start')->nullable();
            $table->string('sem_end')->nullable();
            $table->string('sem_status')->nullable();
            $table->boolean('is_enable_teaching_evaluation')->default(0);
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
        Schema::dropIfExists('semesters');
    }
}