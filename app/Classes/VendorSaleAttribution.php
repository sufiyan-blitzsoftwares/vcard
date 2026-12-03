<?php

namespace App\Classes;

use App\Theme;
use App\Transaction;
use App\User;
use App\VendorProfile;
use App\VendorSale;
use App\VendorThemeSelection;
use Illuminate\Support\Facades\Session;

class VendorSaleAttribution
{
    public static function rememberSelection(VendorThemeSelection $selection): void
    {
        Session::put('vendor_sale_attribution', [
            'vendor_user_id' => $selection->vendor_user_id,
            'vendor_theme_selection_id' => $selection->selection_id,
            'theme_id' => $selection->theme_id,
        ]);
    }

    public static function getSelection(): ?array
    {
        return Session::get('vendor_sale_attribution');
    }

    public static function clearSelection(): void
    {
        Session::forget('vendor_sale_attribution');
    }

    public static function recordSaleForTransaction(?Transaction $transaction): void
    {
        if (!$transaction) {
            return;
        }

        $attribution = self::getSelection();

        if (!$attribution || strtoupper((string) $transaction->payment_status) !== 'SUCCESS') {
            return;
        }

        $selection = VendorThemeSelection::where('selection_id', $attribution['vendor_theme_selection_id'])
            ->where('vendor_user_id', $attribution['vendor_user_id'])
            ->where('theme_id', $attribution['theme_id'])
            ->where('status', 1)
            ->first();

        if (!$selection) {
            self::clearSelection();
            return;
        }

        $alreadyRecorded = VendorSale::where('sale_source', 'plan_purchase')
            ->where('business_card_id', $transaction->gobiz_transaction_id)
            ->exists();

        if ($alreadyRecorded) {
            self::clearSelection();
            return;
        }

        $vendor = VendorProfile::firstOrCreate(
            ['vendor_user_id' => $selection->vendor_user_id],
            [
                'vendor_code' => 'VND-' . strtoupper(substr(md5($selection->vendor_user_id), 0, 6)),
                'company_name' => optional(User::where('user_id', $selection->vendor_user_id)->first())->name,
                'contact_email' => optional(User::where('user_id', $selection->vendor_user_id)->first())->email,
                'commission_rate' => 20,
            ]
        );

        $grossAmount = (float) ($selection->template_price ?? 0);
        if ($grossAmount <= 0) {
            $grossAmount = (float) $transaction->transaction_amount;
        }
        $vendorAmount = round(($grossAmount * (float) $vendor->commission_rate) / 100, 2);

        VendorSale::create([
            'vendor_sale_id' => uniqid('vs_'),
            'vendor_user_id' => $selection->vendor_user_id,
            'vendor_theme_selection_id' => $selection->selection_id,
            'theme_id' => $selection->theme_id,
            'business_card_id' => $transaction->gobiz_transaction_id,
            'sale_currency' => $transaction->transaction_currency,
            'gross_amount' => $grossAmount,
            'vendor_amount' => $vendorAmount,
            'sale_status' => 'credited',
            'sale_source' => 'plan_purchase',
            'sold_at' => now(),
        ]);

        $vendor->increment('lifetime_gross_sales', $grossAmount);
        $vendor->increment('lifetime_vendor_earnings', $vendorAmount);

        self::clearSelection();
    }
}
