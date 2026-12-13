<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'total_price',
        'status',
        'recipient_name',
        'phone',
        'address',
        'notes',
        'courier_name',
        'tracking_number',
        'courier_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
    // Nomor penerima dalam format WhatsApp internasional (62...)
    public function getWhatsappNumberAttribute(): string
    {
        $nomor = preg_replace('/\D+/', '', (string) $this->phone);
        if (str_starts_with($nomor, '0')) {
            return '62' . substr($nomor, 1);
        }
        if (str_starts_with($nomor, '8')) {
            return '62' . $nomor;
        }
        return $nomor;
    }
    // Relasi pesanan dengan ulasan produk
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}