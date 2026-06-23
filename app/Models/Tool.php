<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tool extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'website_url',
        'pricing_type',
        'logo',
        'short_description',
        'long_description',
        'meta_title',
        'meta_description',
        'featured',
        'status',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

     // Auto slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tool) {
            if (empty($tool->slug)) {
                $tool->slug = Str::slug($tool->name);
            }
        });

        static::updating(function ($tool) {
            if (empty($tool->slug)) {
                $tool->slug = Str::slug($tool->name);
            }
        });
    }
    public function tags()
{
    return $this->belongsToMany(Tag::class, 'tool_tags');
}
}
