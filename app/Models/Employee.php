<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'position',
        'salary',
        'company_id',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
