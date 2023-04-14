<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class QuickquoteCreateQuickquoteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quickquotes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('first_name', 250);
            $table->string('last_name', 250)->nullable();
            $table->string('email', 250);
            $table->string('company', 250)->nullable();
            $table->string('phone', 50);
            $table->string('event_location', 250)->nullable();
            $table->string('venue_name', 250)->nullable();
            $table->string('event_startdate', 20);
            $table->string('event_finishdate', 20);
            $table->string('attach', 350);
            $table->text('note')->nullable();
            $table->text('services')->nullable();
            $table->text('receive')->nullable();
            $table->string('status', 60)->default('published');
            $table->timestamps();
        });
        
         Schema::create('qq_services', function (Blueprint $table) {
           $table->id();
            $table->string('name', 120);
            $table->timestamps();
        });
        
         Schema::create('qq_receive', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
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
        Schema::dropIfExists('quickquotes');
        Schema::dropIfExists('qq_services');
        Schema::dropIfExists('qq_receive');
    }
}
