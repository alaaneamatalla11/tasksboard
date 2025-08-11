<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'priority',
        'status',
        'assigned_to',
        'project_id',
        'created_by',
    ];
    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function assignedtask ()
    {
        return $this->belongsTo(User::class);
    }
    public function project ()
    {
        return $this->belongsTo(Project::class);
    }
    public function createdby ()
    {
        return $this->belongsTo(User::class);
    }





}
