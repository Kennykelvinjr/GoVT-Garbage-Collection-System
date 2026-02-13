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
        Schema::table('payments', function (Blueprint $table) {
            $table->index('payment_date');
            $table->index('created_at');
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->index('status');
            $table->index('collected_at');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['payment_date']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['collected_at']);
            $table->dropIndex(['created_at']);
        });
    }
};
