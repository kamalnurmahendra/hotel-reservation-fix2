<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'user_id',
        'guest_name',
        'guest_email',
        'guest_phone',
        'check_in',
        'check_out',
        'number_of_guests',
        'total_price',
        'special_requests',
        'status',
        'payment_status',
        'payment_method',
        'payment_reference',
        'checked_in_at',
        'checked_out_at',
        'final_amount',
        'late_checkout_fee',
        'early_checkout_discount',
        'additional_charges',
        'service_charge',
        'tax_amount',
        'checkout_details',
        'checkout_processed_by',
        'payment_processed_by',
        'reservation_code'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'total_price' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'late_checkout_fee' => 'decimal:2',
        'early_checkout_discount' => 'decimal:2',
        'additional_charges' => 'decimal:2',
        'service_charge' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'checkout_details' => 'array'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateReservationCode()
    {
        return 'RES' . date('Ymd') . strtoupper(Str::random(6));
    }

    /**
     * Check if reservation is eligible for check-out
     */
    public function isEligibleForCheckOut()
    {
        return $this->status === 'checked_in' && $this->checked_in_at !== null;
    }

    /**
     * Get formatted check-out details
     */
    public function getFormattedCheckOutDetailsAttribute()
    {
        if (!$this->checkout_details) {
            return null;
        }

        $details = is_string($this->checkout_details) ? json_decode($this->checkout_details, true) : $this->checkout_details;
        return $details;
    }

    /**
     * Get calculated savings (early checkout discount)
     */
    public function getSavingsAttribute()
    {
        return $this->early_checkout_discount ?? 0;
    }

    /**
     * Get total charges (excluding discounts)
     */
    public function getTotalChargesAttribute()
    {
        $baseAmount = $this->total_price ?? 0;
        $additionalCharges = $this->additional_charges ?? 0;
        $lateFees = $this->late_checkout_fee ?? 0;
        $serviceCharge = $this->service_charge ?? 0;
        $tax = $this->tax_amount ?? 0;

        return $baseAmount + $additionalCharges + $lateFees + $serviceCharge + $tax;
    }

    /**
     * Scope for completed reservations
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for checked-in reservations
     */
    public function scopeCheckedIn($query)
    {
        return $query->where('status', 'checked_in');
    }

    /**
     * Get duration of stay in days
     */
    public function getStayDurationAttribute()
    {
        if (!$this->checked_in_at || !$this->checked_out_at) {
            return null;
        }

        $checkIn = \Carbon\Carbon::parse($this->checked_in_at);
        $checkOut = \Carbon\Carbon::parse($this->checked_out_at);

        return $checkIn->diffInDays($checkOut->copy()->endOfDay());
    }

    /**
     * Get actual nights stayed vs planned nights
     */
    public function getNightComparisonAttribute()
    {
        $plannedNights = \Carbon\Carbon::parse($this->check_in)
            ->diffInDays(\Carbon\Carbon::parse($this->check_out));

        $actualNights = $this->stay_duration ?? $plannedNights;

        return [
            'planned' => $plannedNights,
            'actual' => $actualNights,
            'difference' => $actualNights - $plannedNights
        ];
    }
}