<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
    * Run the migrations.
    */
    public function up(): void
    {
        Schema::create('announces', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('body');
            $table->float('price', 8, 2);
            $table->unsignedBigInteger('user_id');  //creo la relazione 1 to N
            $table->foreign('user_id')->references('id')->on('users');

            $table->unsignedBigInteger('category_id');  
            $table->foreign('category_id')->references('id')->on('categories');
            $table->timestamps();
        });
    }
    
    /**
    * Reverse the migrations.
    */
    public function down(): void
    {
        Schema::dropIfExists('announces');
    }
};
