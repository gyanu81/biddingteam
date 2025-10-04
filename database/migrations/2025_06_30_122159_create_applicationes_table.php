<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationesTable extends Migration
{
 public function up()
 {
     Schema::create('applicationes', function (Blueprint $table) {
         $table->id();
       $table->string('applied_in_adv')->nullable();
    $table->string('post')->nullable();
    $table->string('subject')->nullable();
    $table->string('name')->nullable();
    $table->string('gender')->nullable();
    $table->string('dob')->nullable();
    $table->string('physically_handicapped')->nullable();
    $table->string('handicap_details')->nullable();
    $table->string('category')->nullable();
    $table->string('mobile')->nullable();
    $table->string('email')->nullable();
    $table->string('bed_university')->nullable();
    $table->string('bed_subject')->nullable();
    $table->string('bed_year')->nullable();
    $table->string('bed_marks', 5, 2)->nullable();
    $table->string('bed_division')->nullable();
    $table->string('roll_number')->nullable();
    $table->string('payment_receipt')->nullable();
    $table->string('caste_certificate')->nullable();
         $table->string('status')->nullable();
         $table->timestamps();
     });
 }

 public function down()
 {
     Schema::dropIfExists('applicationes');
 }
}