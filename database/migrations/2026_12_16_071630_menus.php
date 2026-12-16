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
        //
        Schema::create('menus', function(Blueprint $table){
            $table->id();
            $table->foreignId('merchant_id')
                  ->constrained('merchants')
                  ->cascadeOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('photo')->nullable();
            $table->decimal('price', 12, 2);// decimal(total_digit, dibelakang_koma)
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
