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
        Schema::create('product_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            
            $table->string('product_name');
            $table->text('specification')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('destination_country', 100)->nullable();
            $table->date('deadline')->nullable();
            $table->text('additional_notes')->nullable();
            
            $table->string('status')->default('pending_analysis');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_requests');
    }
};
