<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project_user extends Model
{
    protected $fillable = [
        'project_id',
        'user_id',
        'role'
    ];

    protected $table = 'project_user';
    public $timestamps = false;

}


