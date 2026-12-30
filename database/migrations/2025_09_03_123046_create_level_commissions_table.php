<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('level_commissions', function (Blueprint $table) {
            $table->id();
            $table->integer('level')->unique();
            $table->string('level_name');
            $table->decimal('min_invest', 15, 2);
            $table->integer('direct_referral')->default(0);
            $table->decimal('commission', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('level_commissions');
    }
};
