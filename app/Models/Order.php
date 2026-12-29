<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_DIKIRIM = 'dikirim';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    public const PAYMENT_BELUM_DIBAYAR = 'belum_dibayar';
    public const PAYMENT_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const PAYMENT_LUNAS = 'lunas';
    public const PAYMENT_DIBATALKAN = 'dibatalkan';

    public const METHOD_TRANSFER_BANK = 'transfer_bank';
    public const METHOD_QRIS = 'qris';
    public const METHOD_COD = 'cod';

    protected $fillable = [
        'order_number',
        'user_id',
        'total_amount',
        'payment_status',
        'order_status',
        'payment_method',
        'recipient_name',
        'recipient_phone',
        'shipping_address',
        'notes',
        'cancelled_at',
        'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'cancelled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function orderStatuses(): array
    {
        return [
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_DIKIRIM => 'Dikirim',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
        ];
    }

    public static function paymentStatuses(): array
    {
        return [
            self::PAYMENT_BELUM_DIBAYAR => 'Belum Dibayar',
            self::PAYMENT_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::PAYMENT_LUNAS => 'Lunas',
            self::PAYMENT_DIBATALKAN => 'Dibatalkan',
        ];
    }

    public static function paymentMethods(): array
    {
        return [
            self::METHOD_TRANSFER_BANK => 'Transfer Bank',
            self::METHOD_QRIS => 'QRIS',
            self::METHOD_COD => 'Bayar di Tempat (COD)',
        ];
    }

    public static function generateOrderNumber(): string
    {
        do {
            $number = 'FRT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        } while (self::where('order_number', $number)->exists());

        return $number;
    }

    public function getOrderStatusLabelAttribute(): string
    {
        return self::orderStatuses()[$this->order_status] ?? ucfirst($this->order_status);
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return self::paymentStatuses()[$this->payment_status] ?? ucfirst(str_replace('_', ' ', $this->payment_status));
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::paymentMethods()[$this->payment_method] ?? ucfirst(str_replace('_', ' ', $this->payment_method));
    }

    /**
     * Badge classes aligned with DESIGN.md Section 5.E
     */
    public function getOrderStatusBadgeClassAttribute(): string
    {
        return match ($this->order_status) {
            self::STATUS_PENDING => 'bg-amber-100 text-amber-800',
            self::STATUS_DIPROSES, self::STATUS_DIKIRIM => 'bg-blue-100 text-blue-800',
            self::STATUS_SELESAI => 'bg-green-100 text-green-800',
            self::STATUS_DIBATALKAN => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function getPaymentStatusBadgeClassAttribute(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_BELUM_DIBAYAR => 'bg-amber-100 text-amber-800',
            self::PAYMENT_MENUNGGU_VERIFIKASI => 'bg-blue-100 text-blue-800',
            self::PAYMENT_LUNAS => 'bg-green-100 text-green-800',
            self::PAYMENT_DIBATALKAN => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function canBeCancelledByUser(): bool
    {
        return $this->order_status === self::STATUS_PENDING;
    }

    public function isCancelled(): bool
    {
        return $this->order_status === self::STATUS_DIBATALKAN;
    }
}
