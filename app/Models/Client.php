<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\ShortUrl;

class Client extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
    ];

    public function users(){
        return $this->hasMany(User::class,'company_id');
    }

    public function shortUrls(){
        return $this->hasMany(ShortUrl::class,'company_id');
    }

    
}
