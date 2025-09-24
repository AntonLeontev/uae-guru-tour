<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionThree extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_two',
        'item_1',
        'item_1_description',
        'item_2',
        'item_2_description',
        'item_3',
        'item_3_description',
        'item_4',
        'item_4_description',
    ];
}
