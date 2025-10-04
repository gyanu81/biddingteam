<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransportRatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transport__rates', function (Blueprint $table) {
            $table->id();
            $table->string('enquiry_id')->nullable();
            $table->string('from_picode')->nullable();
            $table->string('from_address')->unique();
            $table->timestamp('to_picode')->nullable();
            $table->string('to_address')->nullable();
            $table->string('ans_rate_user_id')->nullable();
            $table->string('rate')->nullable();
            $table->string('Status')->nullable();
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
        Schema::dropIfExists('transport__rates');
    }
}
