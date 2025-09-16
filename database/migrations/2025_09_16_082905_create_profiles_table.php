<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

     // Run the migrations.

    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();


            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Add columns for the user profile data.
            $table->string('phone_number')->nullable();
            $table->string('address')->nullable();
            $table->string('bio')->nullable();
            
            // These are the `created_at` and `updated_at` columns.
            $table->timestamps();
        });
    }


     // Reverse the migrations.

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};