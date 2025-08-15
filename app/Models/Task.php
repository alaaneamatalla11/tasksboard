<?php

namespace App\Models;
use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;



use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use LogsActivity , HasFactory;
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

    public function assignedTask ()
    {
        return $this->belongsTo(User::class);
    }
    public function project ()
    {
        return $this->belongsTo(Project::class);
    }
    public function createdBy ()
    {
        return $this->belongsTo(User::class);
    }





}
