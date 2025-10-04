<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'first_name',
        'last_name',
        'company_id',
        'email',
        'phone',
        'document',
    ];

    // Relationship: Employee belongs to a Company
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
