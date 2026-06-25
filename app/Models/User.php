<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Client;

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
        'name',
        'email',
        'password',
        'role',
        'company_id',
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The company this user belongs to (null for SuperAdmin).
     */
    public function client()
    {
        return $this->belongsTo(Client::class, 'company_id');
    }

    /**
     * Short URLs created by this user.
     */
    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class);
    }

    public function isSuperAdmin(){
        return $this->role === 'super_admin';
    }
    public function isAdmin(){
        return $this->role === 'admin';
    }
    public function isMember(){
        $this->role === 'member';
    }
}
