<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerigraphieRebut extends Model
{
    protected $table = 'serigraphie_rebuts';
    
    protected $fillable = [
        'OFID', // Pour lier avec serigraphie_declaration
        'date_declaration',
        'quantite',
        'composant_id',
        'defaut_id',
        'commentaire'
    ];
    
    protected $dates = [
        'date_declaration'
    ];
    
    // Relation avec la table serigraphie_declaration pour récupérer commande, product, client
    public function declaration()
    {
        return $this->belongsTo(SerigraphieDeclaration::class, 'OFID', 'OFID');
    }
    
    // Relations avec vos vraies tables
    public function composant()
    {
        return $this->belongsTo(\App\Models\Product::class, 'composant_id', 'id');
    }
    
    public function defaut()
    {
        return $this->belongsTo(\App\Models\DefaultEntry::class, 'defaut_id', 'id');
    }
}