<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kosts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['putra', 'putri', 'campur'])->default('campur');
            $table->string('city', 100);
            $table->text('address');
            $table->text('description');
            $table->text('rules')->nullable();
            $table->json('facilities')->nullable();
            $table->string('bank_name', 100)->default('BCA');
            $table->string('bank_account_number', 50)->default('1234567890');
            $table->string('bank_account_holder', 120)->default('Pemilik Kost');
            $table->string('whatsapp_number', 25)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kosts');
    }
};
