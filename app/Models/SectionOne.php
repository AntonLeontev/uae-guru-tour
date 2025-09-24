<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionOne extends Model
{
    use HasFactory;

    protected $fillable = [
        'about_us',
        'about_us_url',
        'online_selection',
        'online_selection_url',
        'contact',
        'contact_url',
        'whatsapp',
        'whatsapp_url',
        'its_time_for_dreams_to_come_true',
        'maldive',
        'find_the_best_tour',
        'image',
    ];
}
