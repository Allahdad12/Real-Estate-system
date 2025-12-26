<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'user_id', 'title', 'location', 'price','city','property_type','size',
        'bedrooms', 'bathrooms', 'status', 'description','created_by'
    ];

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
