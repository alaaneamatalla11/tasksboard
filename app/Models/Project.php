<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;



class Project extends Model
{
    use LogsActivity ,HasFactory;


    protected $fillable = [
        'name',
        'description',
        'status',
        'user_id'
    ];
    public function tasks ()
    {
        return $this->hasMany(Task::class);
    }
    public function members()
    {
        return $this->belongsToMany(User::class, 'project_users')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function admins()
    {
        return $this->members()->wherePivot('role', 'admin');
    }


    public function staff()
    {
        return $this->members()->wherePivot('role', 'staff');
    }





}


