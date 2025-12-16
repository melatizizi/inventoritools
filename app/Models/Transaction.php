<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
    'item_id', 'admin_id', 'borrower_name', 'department', 'quantity', 'borrowed_at', 'expected_return_at', 'returned_at', 'notes', 'status', 'condition', 'completeness_on_borrow', 'completeness_notes_on_borrow'
    ];

    /**
     * Cast date/time fields to Carbon instances so ->format() is available.
     */
    protected $casts = [
        'borrowed_at' => 'datetime',
        'expected_return_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'item_id');
    }
}
