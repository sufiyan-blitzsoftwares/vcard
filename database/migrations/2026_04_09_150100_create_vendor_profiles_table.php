<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_user_id')->unique();
            $table->string('vendor_code')->unique();
            $table->string('company_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('business_address')->nullable();
            $table->text('about')->nullable();
            $table->decimal('commission_rate', 5, 2)->default(20.00);
            $table->decimal('lifetime_gross_sales', 15, 2)->default(0);
            $table->decimal('lifetime_vendor_earnings', 15, 2)->default(0);
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_profiles');
    }
};
