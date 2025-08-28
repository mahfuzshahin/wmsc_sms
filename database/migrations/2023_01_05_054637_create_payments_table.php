<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->integer('tr_id')->unique();
            $table->integer('st_id')->nullable();
            $table->string('st_roll')->nullable();
            $table->integer('received_by')->nullable();
            $table->integer('pay_amount');
            $table->string('pay_mode')->nullable();
            $table->string('scroll_no')->nullable();
            $table->date('pay_date')->nullable();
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
        Schema::dropIfExists('payments');
    }
}