<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'name',
        'email',
        'logo',
        'website',
    ];

    // Relationship: Company has many Employees
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
