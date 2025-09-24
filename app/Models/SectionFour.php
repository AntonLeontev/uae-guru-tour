<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionFour extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subTitle',
        'description',
        'image',
        'logo',
    ];
}
