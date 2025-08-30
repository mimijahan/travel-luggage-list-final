<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Luggage extends Model
{
    use HasFactory;

    protected $table = 'luggage_list';

    protected $fillable = [
        'bag_type',
        'size',
        'price',
        'color'
    ];
}