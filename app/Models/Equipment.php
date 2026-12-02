<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipment'; // Explicitly define table name

    protected $fillable = [
        'user_id', 
        'equipment_name', 
        'category', 
        'unit_price', 
        'description', 
        'availability_status'
    ];

    // Equipment belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}