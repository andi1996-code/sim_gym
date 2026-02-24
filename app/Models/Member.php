<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'member_package_id',
        'start_date',
        'expired_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expired_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($member) {
            if (empty($member->member_code)) {
                $member->member_code = self::generateMemberCode();
            }
        });
    }

    public static function generateMemberCode()
    {
        $prefix = 'GYM';
        $year = date('y');
        $month = date('m');

        // Get the last member code for this month
        $lastMember = self::where('member_code', 'like', $prefix . $year . $month . '%')
            ->orderBy('member_code', 'desc')
            ->first();

        if ($lastMember) {
            $lastNumber = intval(substr($lastMember->member_code, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function memberPackage()
    {
        return $this->belongsTo(MemberPackage::class, 'member_package_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'member_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function classBookings()
    {
        return $this->hasMany(ClassBooking::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && ($this->expired_date === null || Carbon::now()->lte($this->expired_date));
    }
}
