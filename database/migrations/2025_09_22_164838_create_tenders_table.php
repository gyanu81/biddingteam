<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTendersTable extends Migration
{
 public function up()
 {
     Schema::create('tenders', function (Blueprint $table) {
         $table->id();
         
            $table->string('reference_no', 255)->nullable();   // Bid No/RFP/GEM
            $table->string('tender_title', 255)->nullable();   // Title
            $table->string('scope', 255)->nullable();
            $table->string('department', 255)->nullable();
            $table->string('state', 255)->nullable();
            $table->string('district', 255)->nullable();

            $table->string('start_date', 255)->nullable();
            $table->string('tender_end_date', 255)->nullable();

            $table->string('tender_fee', 255)->nullable();
            $table->string('emd', 255)->nullable();
            $table->string('pbg', 255)->nullable();
            $table->string('view_price', 255)->nullable();

            $table->string('pdf', 255)->nullable();
            $table->string('image', 255)->nullable();
            $table->string('important_url', 255)->nullable();
            $table->string('remark', 255)->nullable();

         $table->string('name')->nullable();
         $table->string('description')->nullable();
        
       
         $table->string('status')->nullable();

         $table->timestamps();
     });
 }

 public function down()
 {
     Schema::dropIfExists('tenders');
 }
}