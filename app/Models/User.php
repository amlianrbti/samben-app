<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'no_wa',
        'password',
        'usia',
        'jenis_kelamin',
        'alamat',
        'role',
        'kontak_pemulihan',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public static function normalizeWa(?string $no): string
    {
        $no = preg_replace('/\D+/', '', $no ?? '');
        if (str_starts_with($no, '0'))  return '62' . substr($no, 1);
        if (str_starts_with($no, '8'))  return '62' . $no;
        return $no; // sudah 62...
    }

    public function businesses()    
    { 
        return $this->hasMany(Business::class); 
    }
    public function applications()  
    { 
        return $this->hasMany(Application::class); 
    }
    public function workHistories() 
    {
         return $this->hasMany(WorkHistory::class); 
    }
    public function reports()       
    { 
        return $this->hasMany(Report::class); 
    }
}
