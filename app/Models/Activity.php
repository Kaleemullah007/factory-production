<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'edits' => 'collection',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * The fields which can't be mass-assigned.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * We don't use both of the default 'created_at' and 'updated_at' fields.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the after value of an edit.
     */
    public function after(string $field): mixed
    {
        return $this->edits[$field][1];
    }

    /**
     * Get the before value of an edit.
     */
    public function before(string $field): mixed
    {
        return $this->edits[$field][0];
    }

    /**
     * Relationship with the Model this activity is tracking.
     */
    public function model()
    {
        return $this->morphTo();
    }

    /**
     * Relationship with User model.
     */
    public function user()
    {
        return $this->morphTo();
    }
}
