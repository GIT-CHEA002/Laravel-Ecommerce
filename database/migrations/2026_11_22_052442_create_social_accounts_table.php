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
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id('social_account_id');
            // can not be nullable, cuz when link or register with social should create user automatically
            $table->foreignId('user_id')
                ->constrained('users', 'user_id')
                ->cascadeOnDelete();
            $table->string('provider', 200);
            $table->string('provider_id', 200);
            $table->string('phone')->nullable();
            $table->string('email')->nullable(); // some provider don't offer an email
            $table->string('avatar')->nullable();

            $table->timestamps();

            // unique the collum 
            $table->unique(['provider', 'provider_id']); // one account of provider = one user only
            $table->unique(['user_id', 'provider']); // one user = one account per provider 

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
