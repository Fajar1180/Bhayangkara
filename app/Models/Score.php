<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = [
        'event_id',
        'member_id',
        'discipline',
        'activeness',
        'cooperation',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'discipline' => 'integer',
        'activeness' => 'integer',
        'cooperation' => 'integer',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getAverageAttribute()
    {
        return round(($this->discipline + $this->activeness + $this->cooperation) / 3, 2);
    }

    public function getTotalAttribute()
    {
        return $this->discipline + $this->activeness + $this->cooperation;
    }
}
