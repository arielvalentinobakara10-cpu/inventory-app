<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected $fillable = [
        'organization_name',
        'address',
        'contact_info',
        'website_or_logo',
        'item_code_format',
        'default_minimum_stock',
        'timezone',
        'date_format',
        'session_timeout_minutes',
        'backup_schedule',
    ];

    protected $casts = [
        'default_minimum_stock'   => 'integer',
        'session_timeout_minutes' => 'integer',
    ];
}