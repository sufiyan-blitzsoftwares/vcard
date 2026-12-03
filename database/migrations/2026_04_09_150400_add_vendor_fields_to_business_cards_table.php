<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_cards', function (Blueprint $table) {
            $table->string('vendor_user_id')->nullable()->after('user_id');
            $table->string('vendor_theme_selection_id')->nullable()->after('theme_id');
        });
    }

    public function down(): void
    {
        Schema::table('business_cards', function (Blueprint $table) {
            $table->dropColumn(['vendor_user_id', 'vendor_theme_selection_id']);
        });
    }
};
