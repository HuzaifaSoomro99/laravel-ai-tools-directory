<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_description',
        'logo',
        'favicon',
        'facebook',
        'linkedin',
        'twitter',
        'meta_title',
        'meta_description',
    ];
}
