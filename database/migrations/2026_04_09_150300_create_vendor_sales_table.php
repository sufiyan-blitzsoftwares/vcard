<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_sales', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_sale_id')->unique();
            $table->string('vendor_user_id');
            $table->string('vendor_theme_selection_id')->nullable();
            $table->string('theme_id');
            $table->string('business_card_id')->nullable();
            $table->string('sale_currency', 10)->default('USD');
            $table->decimal('gross_amount', 15, 2)->default(0);
            $table->decimal('vendor_amount', 15, 2)->default(0);
            $table->string('sale_status')->default('credited');
            $table->string('sale_source')->default('vendor_card');
            $table->timestamp('sold_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_sales');
    }
};
