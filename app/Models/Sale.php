<?php

namespace App\Models;

use App\Http\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use FilterByUser;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'sale_price',
        'product_id',
        'user_id',
        'total_qty',
        'owner_id',
        'total',
        'paid_amount',
        'discount',
        'remaining_amount',
        'payment_method',
        'payment_status',
        'payment_due_date',
        'sub_total_cost',
        'cost_total',
        'sub_total',
        'due_date',
        'serial',
        'serial_number',
        'serial_series',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(SaleProduct::class, 'sale_id', 'id');
    }

    public function saleProducts(): HasMany
    {
        return $this->hasMany(SaleProduct::class);
    }

    public function gatePass(): HasOne
    {
        return $this->hasOne(GatePass::class);
    }
}
