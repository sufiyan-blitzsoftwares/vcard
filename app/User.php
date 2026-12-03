<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use ProtoneMedia\LaravelVerifyNewEmail\MustVerifyNewEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    use MustVerifyNewEmail, Notifiable;

    private const ROLE_LABELS = [
        1 => 'Admin',
        2 => 'User',
        3 => 'Vendor',
        4 => 'Manager',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'profile_image', 'name', 'email', 'mobile_number', 'email_verified_at', 'auth_type', 'password','role_id'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function roles()
    {
        // return $this->belongsTo('App\Role');
          // Explicit foreign/owner keys because your roles table uses role_id as primary key.
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class, 'vendor_user_id', 'user_id');
    }

    public function vendorThemeSelections()
    {
        return $this->hasMany(VendorThemeSelection::class, 'vendor_user_id', 'user_id');
    }

    public function vendorSales()
    {
        return $this->hasMany(VendorSale::class, 'vendor_user_id', 'user_id');
    }

    public function getRoleLabelAttribute(): string
    {
        return __(self::ROLE_LABELS[(int) $this->role_id] ?? 'Unknown');
    }

    // Send new email verification
    public function sendEmailVerificationNotification()
    {
        // Queries
        $config = DB::table('config')->get();

        // Check email verification system is enabled
        if ($config[43]->config_value == '1') {
            try {
                $this->newEmail($this->getEmailForVerification());
            } catch (\Throwable $th) {
                return false;
            }
        }
    }
}
