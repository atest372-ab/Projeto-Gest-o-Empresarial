<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarType extends Model
{
    // Fica vazio! O Laravel sabe que a tabela é "calendar_types"
    protected $fillable = ['name', 'color'];
}