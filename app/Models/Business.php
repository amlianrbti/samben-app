<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'nama_usaha',
        'alamat',
        'latitude',
        'longitude',
        'foto_toko',
        'template_wawancara',
        'template_ditolak',
    ];

    public function user()          
    { 
        return $this->belongsTo(User::class); 
    }
    public function category()      
    { 
        return $this->belongsTo(Category::class); 
    }
    public function jobPosts()      
    { 
        return $this->hasMany(JobPost::class); 
    }
    public function workHistories() 
    { 
        return $this->hasMany(WorkHistory::class); 
    }
}
