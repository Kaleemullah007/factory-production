<?php

namespace App\Models;

use App\Http\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionHistory extends Model
{
    use FilterByUser;
    use HasFactory;

    protected $fillable = [
        'name',
        'qty',
        'wastage_qty',
        'purchase_id',
        'owner_id',
        'product_id',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
