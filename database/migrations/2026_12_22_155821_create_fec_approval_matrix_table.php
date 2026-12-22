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
        Schema::create('fec_approval_matrix', function (Blueprint $table) {
            $table->id();
            $table->boolean('ch')->default(false);
            $table->boolean('am')->default(false);
            $table->boolean('rm')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fec_approval_matrix');
    }
};
