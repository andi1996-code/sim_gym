<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = [
        'invoice',
        'type',
        'member_id',
        'package_id',
        'amount',
        'payment_method',
        'user_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function package()
    {
        return $this->belongsTo(MemberPackage::class, 'package_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
