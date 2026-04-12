<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Table name (opsional, tapi aman ditulis)
     */
    protected $table = 'orders';

    /**
     * Mass assignable fields
     */
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'total_price',
        'status',
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    /**
     * Status constants (biar rapi & konsisten)
     */
    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESS = 'process';
    public const STATUS_DONE    = 'done';

    /**
     * Ambil semua status (buat select option)
     */
    public static function statuses(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PROCESS => 'Diproses',
            self::STATUS_DONE    => 'Selesai',
        ];
    }

    /**
     * Format harga rupiah
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Badge class status (buat CSS)
     */
    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'pending',
            self::STATUS_PROCESS => 'process',
            self::STATUS_DONE    => 'done',
            default => 'pending',
        };
    }
}
