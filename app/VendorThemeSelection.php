<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VendorThemeSelection extends Model
{
    protected $fillable = [
        'selection_id',
        'vendor_user_id',
        'theme_id',
        'template_price',
        'status',
    ];

    protected $casts = [
        'template_price' => 'decimal:2',
    ];

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_user_id', 'user_id');
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class, 'theme_id', 'theme_id');
    }
}
