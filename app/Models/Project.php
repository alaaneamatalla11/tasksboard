<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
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
        return $this->users()->wherePivot('role', 'admin');
    }


    public function staff()
    {
        return $this->users()->wherePivot('role', 'staff');
    }





}


