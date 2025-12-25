<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // 1. Allow these fields to be filled safely
    protected $fillable = [
        'user_id',
        'check_in',
        'check_out'
    ];

    // 2. Tell Laravel to treat these columns as "Dates" automatically
    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    // 3. Link this back to the User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
