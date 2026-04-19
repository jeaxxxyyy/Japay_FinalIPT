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
        Schema::create('statement_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('billing_period')->default('');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();

            $table->index('user_id');
            $table->index('billing_period');
            $table->index('sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('statement_of_accounts');
    }
};
