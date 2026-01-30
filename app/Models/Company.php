<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'location',
        'industry',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);

    }
}
