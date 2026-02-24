<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'duration_day',
        'price',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'package_id');
    }
}
