<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'job_post_id',
        'user_id',
        'status',
        'tanggal_wawancara',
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
