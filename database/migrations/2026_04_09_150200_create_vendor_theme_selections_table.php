<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_theme_selections', function (Blueprint $table) {
            $table->id();
            $table->string('selection_id')->unique();
            $table->string('vendor_user_id');
            $table->string('theme_id');
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique(['vendor_user_id', 'theme_id'], 'vendor_theme_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_theme_selections');
    }
};
