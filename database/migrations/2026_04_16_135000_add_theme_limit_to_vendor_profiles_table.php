<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddThemeLimitToVendorProfilesTable extends Migration
{
    public function up()
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->integer('theme_limit')->default(0)->after('commission_rate');
        });
    }

    public function down()
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->dropColumn('theme_limit');
        });
    }
}
