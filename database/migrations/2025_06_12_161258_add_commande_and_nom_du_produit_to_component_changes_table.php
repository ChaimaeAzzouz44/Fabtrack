<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() :void 
        {
            Schema::table('component_changes', function (Blueprint $table) {
                $table->string('commande')->nullable();
                $table->string('nom_du_produit')->nullable();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('component_changes', function (Blueprint $table) {
            $table->dropColumn('commande');
            $table->dropColumn('nom_du_produit');
        });
    }
};
