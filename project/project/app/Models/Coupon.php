<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $guarded = ['id'];
    protected $casts = [
        'top_up_list' => 'array',
        'card_list' => 'array',
    ];

    protected $appends = ['check_status'];

    public function appliesTo(Order $order): bool
    {
        $allowed = match ($order->order_for) {
            'topup' => $this->top_up_list ?? [],
            'card' => $this->card_list ?? [],
            default => [],
        };
        $parents = $order->orderDetails->pluck('parent_id')->all();

        return !empty($parents) && empty(array_diff($parents, $allowed));
    }

    public function discountFor(Order $order): float
    {
        // Restore the subtotal before a previous coupon when replacing it.
        $subtotal = max(0, $order->amount + $order->discount);
        $discount = $this->discount_type === 'percent'
            ? $subtotal * $this->discount / 100
            : $this->discount;

        return round(min($subtotal, max(0, $discount)), 2);
    }

    public function getCheckStatusAttribute()
    {
        if (!$this->status) {
            return 'In-Active';
        }

        if ($this->start_date < Carbon::now() && $this->end_date > Carbon::now()) {
            return 'Running';
        }

        if ($this->start_date < Carbon::now() && !$this->end_date) {
            return 'Running';
        }

        if ($this->start_date > Carbon::now()) {
            return 'Awaiting-Running';
        }

        return 'Expired';
    }
}
