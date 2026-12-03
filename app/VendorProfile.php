<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    protected $fillable = [
        'vendor_user_id',
        'vendor_code',
        'company_name',
        'contact_email',
        'contact_phone',
        'business_address',
        'about',
        'commission_rate',
        'theme_limit',
        'lifetime_gross_sales',
        'lifetime_vendor_earnings',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'vendor_user_id', 'user_id');
    }

    public function themeSelections()
    {
        return $this->hasMany(VendorThemeSelection::class, 'vendor_user_id', 'vendor_user_id');
    }

    public function sales()
    {
        return $this->hasMany(VendorSale::class, 'vendor_user_id', 'vendor_user_id');
    }
}
