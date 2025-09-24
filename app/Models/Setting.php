<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'whatsapp',
        'phone',
        'phonetwo',
        'phonethree',
        'phonefour',
        'email',
        'address',
        'address_two',
        'telegram',
        'logo',
        'logoDescription',
        'title',
        'description',
        'titletwo',
        'descriptiontwo',
        'three_title',
        'three_description',
        'title_header',
        'footer_description',
        'logofooter',
        'favicon',
        'map',
    ];
}
