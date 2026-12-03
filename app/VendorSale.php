<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VendorSale extends Model
{
    protected $fillable = [
        'vendor_sale_id',
        'vendor_user_id',
        'vendor_theme_selection_id',
        'theme_id',
        'business_card_id',
        'sale_currency',
        'gross_amount',
        'vendor_amount',
        'sale_status',
        'sale_source',
        'sold_at',
    ];

    protected $casts = [
        'sold_at' => 'datetime',
        'gross_amount' => 'decimal:2',
        'vendor_amount' => 'decimal:2',
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_user_id', 'user_id');
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class, 'theme_id', 'theme_id');
    }

    public function businessCard()
    {
        return $this->belongsTo(BusinessCard::class, 'business_card_id', 'card_id');
    }

    public function themeSelection()
    {
        return $this->belongsTo(VendorThemeSelection::class, 'vendor_theme_selection_id', 'selection_id');
    }
}
