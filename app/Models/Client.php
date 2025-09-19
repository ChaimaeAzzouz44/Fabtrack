<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';

    protected $fillable = [
        'name',
        'designation',
        'instruction',
        'instruction_logistique',
        'created_by',
        'updated_by',
    ];

    public function fabOrders()
    {
        return $this->hasMany(FabOrder::class, 'client_id');
    }
    // Relation avec les packing lists
    public function packingLists()
    {
        return $this->hasMany(PackingList::class, 'client', 'designation');
    }
}
