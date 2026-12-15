<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $table = 'Vehicle';

    protected $primaryKey = 'vehicle_id';

    public $timestamps = false;

    protected $fillable = [
        'cust_id',
        'plate_number',
        'make',
        'model',
        'year',
        'engine_model',
    ];

    public function getDisplayNameAttribute(): string
    {
        return trim(implode(' ', [$this->make, $this->model, $this->year]));
    }

    public function jobOrders(): HasMany
    {
        return $this->hasMany(JobOrder::class, 'vehicle_id', 'vehicle_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'cust_id', 'cust_id');
    }
}
