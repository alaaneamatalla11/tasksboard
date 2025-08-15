<?php

namespace App\Models;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;



use Illuminate\Database\Eloquent\Model;

class ProjectUser extends Model
{
    use LogsActivity , HasFactory;
    
    protected $fillable = [
        'project_id',
        'user_id',
        'role'
    ];

    protected $table = 'project_users';
    public $timestamps = false;

}


