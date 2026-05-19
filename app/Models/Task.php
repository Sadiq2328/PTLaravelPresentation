<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model {
    use HasFactory;

    protected $fillable = [
        'owner_id','title','description','status',
        'priority','deadline','progress'
    ];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function members() { return $this->belongsToMany(User::class); }
    public function labels() { return $this->belongsToMany(Label::class); }
    public function comments() { return $this->hasMany(Comment::class); }
}