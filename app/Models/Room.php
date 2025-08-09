<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
    protected $fillable=['name','description','topic_id'];

    public function getNameAttribute($value)
    {
        return ucwords($value);
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name']=strtolower($value);
    }
    
    public function getDescriptionAttribute($value)
    {
        return ucwords($value);
    }
    
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->diffForHumans();
    }

    public function setDescriptionAttribute($value)
    {
        $this->attributes['description']=strtolower($value);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function topic(){
        return $this->belongsTo(Topic::class);
    }
public function messages(){
    return $this->hasMany(Message::class);
}

public function participant(){
    return $this->hasMany(User::class,'participants','user_id','room_id');
}
}
