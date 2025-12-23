<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'amazon_url',
        'image_url',
        'summary',
        'feature_1',
        'feature_2',
        'feature_3',
        'badge',
        'display_order',
    ];
}
