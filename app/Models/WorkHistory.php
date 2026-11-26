<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkHistory extends Model
{
    protected $fillable = [
        'user_id',
        'business_id',
        'posisi',
        'nama_tempat',
        'lama_tahun',
    ];

    public function user()     
    { 
        return $this->belongsTo(User::class); 
    }
    public function business() 
    { 
        return $this->belongsTo(Business::class); 
    }
}
