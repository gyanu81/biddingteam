<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTendercheckoutsTable extends Migration
{
 public function up()
 {
     Schema::create('tendercheckouts', function (Blueprint $table) {
         $table->id();
         $table->string('name')->nullable();
         $table->string('description')->nullable();
         $table->string('pdf')->nullable();
         $table->string('image')->nullable();
         $table->string('status')->nullable();
         $table->timestamps();
     });
 }

 public function down()
 {
     Schema::dropIfExists('tendercheckouts');
 }
}