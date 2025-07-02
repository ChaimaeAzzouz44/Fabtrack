<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PackingList;

class UpdatePackingListStatuses extends Command
{
    protected $signature = 'packing:update-statuses';
    protected $description = 'Met à jour les statuts de toutes les packing lists selon les statuts de leurs produits';

    public function handle()
    {
        $this->info('🔄 Mise à jour des statuts en cours...');

        // On charge tous les PackingLists avec leurs items et réceptions
        $packingLists = PackingList::with('items.receptions')->get();

        foreach ($packingLists as $packingList) {
            $packingList->updateStatus();
        }

        $this->info('✅ Tous les statuts ont été mis à jour avec succès.');
    }
}
