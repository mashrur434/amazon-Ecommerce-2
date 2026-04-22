<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            // User reference
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Plan type: monthly/yearly
            $table->string('plan');

            // Payment info
            $table->decimal('amount', 10, 2);
            $table->string('payment_method'); // stripe/paypal

            // Status: pending/active/cancelled
            $table->string('status')->default('pending');

            // Optional: subscription expiry (important for Prime system)
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
