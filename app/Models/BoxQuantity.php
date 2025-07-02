<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoxQuantity extends Model
{
    use HasFactory;

    protected $fillable = ['product_name', 'contained_quantity'];
}
