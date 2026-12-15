<?php

namespace App\Models;

use App\Http\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use FilterByUser;
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'vehicle_no',
        'vehicle_type',
    ];

    public function gatePasses(): HasMany
    {
        return $this->hasMany(GatePass::class);
    }
}
