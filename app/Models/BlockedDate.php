<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockedDate extends Model
{
    use HasFactory;

    protected $fillable = ['doctor_id', 'blocked_date', 'reason'];

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
