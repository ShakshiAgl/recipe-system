<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'product_id',
        'quantity',
        'status',
    ];

    public const STATUS_DRAFT = 'draft';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function materials()
    {
        // snapshot of materials required for this work order
        return $this->hasMany(WorkOrderMaterial::class);
    }
}


