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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('payer_name'); // Person making payment (not system user)
            $table->string('phone_number'); // e.g. 2547XXXXXXXX
            $table->decimal('amount', 10, 2); // Amount in KES

            $table->string('status')->default('pending'); // pending, paid, failed
            $table->string('checkout_request_id')->nullable(); // Returned by M-Pesa
            $table->string('mpesa_receipt_number')->nullable(); // From callback
            $table->timestamp('transaction_date')->nullable(); // From callback

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
