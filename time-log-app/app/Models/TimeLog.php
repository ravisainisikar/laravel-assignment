<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeLog extends Model
{
    protected $fillable = [
        'user_id',
        'project_id',
        'task_description',
        'time',
        'work_date',
        'minutes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getFormattedTimeAttribute()
    {
        $hours = floor($this->minutes / 60);
        $minutes = $this->minutes % 60;

        return sprintf('%02d:%02d', $hours, $minutes);
    }
}
