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
    public function admin ()
    {
        return $this->belongsTo(User::class);
    }
    public function staff ()
    {
        return $this->belongsToMany(User::class);
    }



}


