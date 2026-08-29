<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'institution',
        'class_or_year',
        'thana',
        'phone',
        'email',
        'address',
        'message',
        'status',
        'admin_notes',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'new' => 'নতুন আবেদন (New)',
            'reviewed' => 'পর্যালোচিত (Reviewed)',
            'approved' => 'অনুমোদিত (Approved)',
            'rejected' => 'বাতিল (Rejected)',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'new' => 'bg-amber-100 text-amber-800 border-amber-300',
            'reviewed' => 'bg-blue-100 text-blue-800 border-blue-300',
            'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'rejected' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }

    public function replies(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(MembershipApplicationReply::class)->latest();
    }
}
