<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalendarAction extends Model
{
    // Fica vazio! O Laravel sabe que a tabela é "calendar_actions"
    protected $fillable = ['name'];
}