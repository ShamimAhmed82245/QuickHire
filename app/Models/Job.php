<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    //use HasFactory;
    
    protected $table = 'job_posts';

    protected $fillable = [
        'title',
        'company',
        'location',
        'category',
        'description',
        'is_featured'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_job_post', 'job_post_id', 'category_id');
    }
}
