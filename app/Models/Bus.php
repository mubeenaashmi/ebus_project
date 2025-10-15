<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','name','number','type','contact','current_lat','current_lng'];

    public function driver()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}