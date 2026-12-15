<?php

namespace App\Models;

use App\Http\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use FilterByUser;
    use HasFactory;

    protected $fillable = ['name', 'price', 'sale_price', 'stock', 'stock_alert', 'status', 'owner_id'];

    public function saleProduct(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function purchaseProduct(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    public function productionProduct(): HasMany
    {
        return $this->hasMany(ProductionHistory::class);
    }

    public function costLedger(): HasMany
    {
        return $this->hasMany(ProductCostLedger::class);
    }

    /**
     * Recompute this product's running weighted-average cost from its
     * production cost ledger (purchase price x (qty + wastage) per batch,
     * averaged over all units ever produced). Call this after any ledger
     * entry for this product is created, changed, or removed.
     */
    public function recalculateAverageCost(): void
    {
        $entries = $this->costLedger()->orderBy('id')->get();

        $qty = 0;
        $value = 0.0;

        foreach ($entries as $entry) {
            $qty += $entry->qty_good;
            $value += $entry->batch_cost;
            $avg = $qty > 0 ? $value / $qty : 0;

            $entry->stock_qty_after = $qty;
            $entry->stock_value_after = $value;
            $entry->avg_cost_after = $avg;
            $entry->save();
        }

        if ($entries->isNotEmpty()) {
            $this->price = round($entries->last()->avg_cost_after, 4);
            $this->save();
        }
    }
}
