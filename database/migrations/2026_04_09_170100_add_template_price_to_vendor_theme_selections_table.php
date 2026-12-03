<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('vendor_theme_selections', 'template_price')) {
            Schema::table('vendor_theme_selections', function (Blueprint $table) {
                $table->decimal('template_price', 15, 2)->default(0)->after('theme_id');
            });
        }

        $rows = DB::table('vendor_theme_selections')
            ->join('themes', 'themes.theme_id', '=', 'vendor_theme_selections.theme_id')
            ->select('vendor_theme_selections.id', 'themes.theme_price')
            ->get();

        foreach ($rows as $row) {
            $rawPrice = trim((string) $row->theme_price);
            $normalized = Str::lower($rawPrice) === 'free'
                ? 0
                : preg_replace('/[^0-9.]/', '', $rawPrice);

            DB::table('vendor_theme_selections')
                ->where('id', $row->id)
                ->update([
                    'template_price' => $normalized === '' ? 0 : (float) $normalized,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('vendor_theme_selections', function (Blueprint $table) {
            $table->dropColumn('template_price');
        });
    }
};
