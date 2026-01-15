<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name', 'description', 'url'];

    public function getNama()
    {
        return 'Michael Samuel Santosa';
    }
}
