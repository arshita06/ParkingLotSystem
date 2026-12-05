<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Vehicle extends Model
{
    use  Notifiable;
    protected $table = 'vehicles';
    protected $guarded = ['id'];
}
