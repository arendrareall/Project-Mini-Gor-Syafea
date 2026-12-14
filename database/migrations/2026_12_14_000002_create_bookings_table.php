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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('phone_number', 30);
            $table->text('address')->nullable();
            $table->string('user_type', 120);
            $table->boolean('is_member')->default(false)->index();
            $table->date('booking_date')->index();
            $table->string('booking_time', 100);
            $table->unsignedSmallInteger('start_minutes');
            $table->unsignedSmallInteger('end_minutes');
            $table->unsignedInteger('price');
            $table->string('payment_method', 50);
            $table->string('payment_proof_path')->nullable();
            $table->string('payment_proof_name')->nullable();
            $table->string('status', 60)->default('Pending Verifikasi')->index();
            $table->string('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
