<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CalidadAire extends Model
{
    use HasFactory;

    protected $table = 'calidad_aires';

    protected $fillable = [
        'sensor_id',
        'pm25',
        'pm10',
        'co2',
        'voc',
    ];
}

