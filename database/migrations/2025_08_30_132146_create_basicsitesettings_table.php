<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBasicsitesettingsTable extends Migration
{
 public function up()
 {
     Schema::create('basicsitesettings', function (Blueprint $table) {
         $table->id();
       
         $table->string('website_name')->nullable();
        $table->string('contact_no')->nullable();
         $table->string('email')->nullable();
         $table->string(column: 'about_us')->nullable();
         $table->string('logo')->nullable();
         $table->string('image')->nullable();
         $table->string('status')->nullable();
         $table->timestamps();
     });
 }

 public function down()
 {
     Schema::dropIfExists('basicsitesettinges');
 }
}