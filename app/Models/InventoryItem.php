<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'description',
        'category',
        'total',
        'borrowed',
        'condition',
        'returned',
        'owner_name',
        'ticket_no',
        'department',
        'completeness',
        'completeness_notes',
        'received_at',
        'exit_date',
        'photo_path',
    ];

    protected $casts = [
        'received_at' => 'date',
        'exit_date' => 'date',
    ];

    public function getAvailableAttribute()
    {
        return $this->total - $this->borrowed;
    }

    public function getBrokenAttribute()
    {
        return self::where('id', $this->id)->where('condition', 'rusak')->count();
    }

    public function getLostAttribute()
    {
        return self::where('id', $this->id)->where('condition', 'hilang')->count();
    }
}
