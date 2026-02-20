<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'gender',
        'skill_level',
        'is_setter',
    ];

    protected $casts = [
        'is_setter' => 'boolean',
    ];

    public function getDisplayLevelAttribute()
    {
        return $this->is_setter ? 'L' : str_repeat('★', $this->skill_level);
    }

    public function getGenderIconAttribute()
    {
        return $this->gender === 'feminino' ? '♀' : '♂';
    }
}