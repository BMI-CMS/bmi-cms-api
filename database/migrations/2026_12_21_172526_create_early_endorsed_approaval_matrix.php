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
        Schema::create('early_endorsed_approaval_matrix', function (Blueprint $table) {
            $table->id();
            $table->string('reason');
            $table->boolean('ch')->default(false);
            $table->boolean('am')->default(false);
            $table->boolean('rm')->default(false);
            $table->boolean('gh')->default(false);
            $table->boolean('ro')->default(false);
            $table->boolean('arm')->default(false);
            $table->boolean('rcd_head')->default(false);
            $table->boolean('eca_officer')->default(false);
            $table->boolean('legal_officer')->default(false);
            $table->boolean('cead_head')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('early_endorsed_approaval_matrix');
    }
};
