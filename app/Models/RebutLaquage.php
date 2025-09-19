<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RebutLaquage extends Model
{
    protected $table = 'rebut_laquage';
    
    protected $fillable = [
        'OFID', // Pour lier avec Laquage
        'date_declaration',
        'quantite',
        'composant',
        'defaut',
        'commentaire'
    ];
    
    protected $dates = [
        'date_declaration'
    ];
    
    // Relation avec la table serigraphie_declaration pour récupérer commande, product, client
    public function declaration()
    {
        return $this->belongsTo(Laquage::class, 'OFID', 'OFID');
    }
    
}