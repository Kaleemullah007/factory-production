<?php

namespace App\Models;

use App\Http\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use FilterByUser;
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'cnic',
        'mobile',
    ];

    public function gatePasses(): HasMany
    {
        return $this->hasMany(GatePass::class);
    }
}
