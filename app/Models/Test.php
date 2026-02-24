<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    public $table = 'tests';
    protected $fillable = ['name', 'email', 'message'];
}
