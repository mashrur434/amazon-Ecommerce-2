<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'thumbnail',
        'categorya_id',
        'department_id',
        'video_path'
        
    ];

    public function categorya()
    {
        return $this->belongsTo(Categorya::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function watches()
{
    return $this->hasMany(WatchHistory::class);
}
    public function getViewsAttribute()
{
    return $this->watches()->count();
}
 public function vratings()
{
    return $this->hasMany(\App\Models\VRating::class, 'video_id');
}
public function getAvgRatingAttribute()
{
    return $this->vratings()->avg('vrating');
}
}
