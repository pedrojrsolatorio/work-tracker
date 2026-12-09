<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSession extends Model
{
    protected $fillable = [
        'date',
        'target_seconds',
        'worked_seconds',
        'status',
        'current_start_time'
    ];

    protected $casts = [
        'date' => 'date',
        'current_start_time' => 'datetime'
    ];

    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class)->latest();
    }

    public function getRemainingSecondsAttribute()
    {
        return max(0, $this->target_seconds - $this->worked_seconds);
    }

    public function getProgressPercentageAttribute()
    {
        return $this->target_seconds > 0
            ? min(100, round(($this->worked_seconds / $this->target_seconds) * 100, 2))
            : 0;
    }

    public static function formatSeconds($seconds)
    {
        if ($seconds < 60) {
            return round($seconds) . ' seconds';
        } elseif ($seconds < 3600) {
            return number_format($seconds / 60, 1) . ' minutes';
        } else {
            return gmdate('H:i:s', $seconds);
        }
    }
}
