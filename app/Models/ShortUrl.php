<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Client;

class ShortUrl extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'long_url',
        'hits',
        'company_id',
        'user_id',
    ];

    public function client(){
        return $this->belongsTo(Client::class,'company_id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }


    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isSuperAdmin()) {
            return $query;
        }

        if ($user->isAdmin()) {
            return $query->where('company_id', $user->company_id);
        }

        // Member (and any other role) only sees their own.
        return $query->where('user_id', $user->id);
    }
    /**
     * Generate a unique 6-character base62 short code.
     */
    public static function generateUniqueCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
