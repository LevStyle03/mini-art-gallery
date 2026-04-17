<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['user_id','artwork_id','comment','parent_id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function replies(){
    return $this->hasMany(Comment::class,'parent_id')
                ->with('replies','user');
    }

    public function parent(){
        return $this->belongsTo(Comment::class,'parent_id');
    }
}
