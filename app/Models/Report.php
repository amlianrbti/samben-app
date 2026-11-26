<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'job_post_id',
        'user_id',
        'alasan',
    ];

    public function jobPost() 
    { 
        return $this->belongsTo(JobPost::class); 
    }
    public function user()    
    { 
        return $this->belongsTo(User::class); 
    }
}
