<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_recordings', function (Blueprint $table) {
            $table->boolean('is_contacted')->default(false)->index()->after('next_action_date');
        });
    }

    public function down(): void
    {
        Schema::table('contact_recordings', function (Blueprint $table) {
            $table->dropIndex(['is_contacted']);
            $table->dropColumn('is_contacted');
        });
    }
};
