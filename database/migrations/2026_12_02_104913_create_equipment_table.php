<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            // Foreign key linking to the user who created it
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('equipment_name');
            $table->string('category'); // paddles, balls, nets, accessories
            $table->decimal('unit_price', 8, 2);
            $table->text('description');
            $table->string('availability_status'); // available, unavailable
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};