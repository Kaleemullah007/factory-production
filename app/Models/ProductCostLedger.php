<?php

namespace App\Models;

use App\Http\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductCostLedger extends Model
{
    use FilterByUser;
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'product_id',
        'production_history_id',
        'purchase_id',
        'unit_cost',
        'qty_good',
        'qty_wastage',
        'batch_cost',
        'stock_qty_after',
        'stock_value_after',
        'avg_cost_after',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function productionHistory(): BelongsTo
    {
        return $this->belongsTo(ProductionHistory::class, 'production_history_id');
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }
}
