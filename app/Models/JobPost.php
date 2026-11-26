<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $fillable = [
        'business_id',
        'judul',
        'deskripsi',
        'tipe_gaji',
        'besaran_gaji',
        'foto',
        'is_urgent',
        'status',
        'views',
        'expires_at',
    ];

    public function business()     
    { 
        return $this->belongsTo(Business::class); 
    }
    public function applications() 
    { 
        return $this->hasMany(Application::class); 
    }
    public function reports()      
    { 
        return $this->hasMany(Report::class); 
    }
}
