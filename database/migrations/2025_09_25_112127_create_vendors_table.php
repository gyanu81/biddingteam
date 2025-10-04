<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
 public function up()
 {
     Schema::create('vendors', function (Blueprint $table) {
         $table->id();

           // Personal Info
        $table->string('first_name')->nullable();
        $table->string('last_name')->nullable();
        $table->string('email')->unique();
        $table->string('phone')->unique();
        $table->string('gender')->nullable();
        $table->date('dob')->nullable();

        // Company Info
        $table->string('company_name');
        $table->string('company_registration_number')->nullable();
        $table->string('company_type')->nullable();
        $table->string('industry')->nullable();
        $table->text('company_address')->nullable();

        // Business Info
        $table->string('gst')->nullable();
        $table->string('state')->nullable();
        $table->string('district')->nullable();
        $table->string('department')->nullable();
        $table->string('work_segment')->nullable(); // store as JSON
        $table->string('nature_of_work')->nullable();
        $table->string('service')->nullable(); // store as JSON
        $table->string('product')->nullable(); // store as JSON
        $table->string('sale_type')->nullable();

        // Security
        $table->string('password')->nullable();

        // Documents
        $table->string('company_registration_certificate')->nullable();
        $table->string('pan_card')->nullable();
        $table->string('profile_picture')->nullable();
        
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
     Schema::dropIfExists('vendors');
 }
}