<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SerigraphieDeclaration;
use Illuminate\Support\Facades\DB;
use App\Models\SeriQuality;

class SerigraphieController extends Controller
{
    public function index()
    {
        $data = DB::table('ofplanning')
            ->leftJoin(DB::raw('(
            SELECT OFID, SUM(qte_fab) as total_qte_fab
            FROM serigraphie_declaration
            GROUP BY OFID
        ) as serigraphie_summary'), 'ofplanning.OFID', '=', 'serigraphie_summary.OFID')
            ->select(
                'ofplanning.OFID',
                'ofplanning.commande',
                'ofplanning.prod_des',
                'ofplanning.client',
                'ofplanning.statut',
                'ofplanning.qte_reel',
                'ofplanning.qte_plan',
                'ofplanning.created_at',
                DB::raw('COALESCE(serigraphie_summary.total_qte_fab, 0) as qte_fab')
            )
            ->groupBy(
                'ofplanning.OFID',
                'ofplanning.commande',
                'ofplanning.prod_des',
                'ofplanning.client',
                'ofplanning.statut',
                'ofplanning.qte_reel',
                'ofplanning.qte_plan',
                'ofplanning.created_at',
                'serigraphie_summary.total_qte_fab'
            )
            ->orderBy('ofplanning.created_at', 'desc')
            ->get();

        return view('serigraphie.index', compact('data'));
    }
    public function updateDeclaration(Request $request, $id)
    {
        $record = SerigraphieDeclaration::findOrFail($id);
        $record->update($request->only(['date_debut', 'date_fin', 'qte_fab', 'Comment','Mat_quality','Mat_prod']));
        return response()->json(['success' => true]);
    }

    public function deleteDeclaration($id)
    {
        SerigraphieDeclaration::destroy($id);
        return response()->json(['success' => true]);
    }
    public function create($encodedOFID)
    {
        $OFID = base64_decode($encodedOFID);

        $planning = DB::table('ofplanning')->where('OFID', $OFID)->first();
        if (!$planning) {
            return redirect()->route('serigraphie.index')->with('error', 'OF introuvable.');
        }
        $components = DB::table('products')
            ->where('product_name', $planning->prod_des)
            ->pluck('component_name');

        // Set the current status in the form
        $currentStatus = $planning->statut;

        return view('serigraphie.form', compact('planning', 'components', 'currentStatus'));
    }


   /* public function store(Request $request)
    {
        $validated = $request->validate([
            'OFID' => 'required|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'qte_fab' => 'required|integer|min:0',
            'Comment' => 'nullable|string',
        ]);

        $planning = DB::table('ofplanning')->where('OFID', $validated['OFID'])->first();

        DB::table('serigraphie_declaration')->insert([
            'OFID' => $validated['OFID'],
            'commande' => $planning->commande ?? null,
            'product' => $planning->prod_des ?? null,
            'client' => $planning->client ?? null,
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
            'qte_fab' => $validated['qte_fab'],
            'Comment' => $validated['Comment'],

            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('serigraphie.index')->with('success', 'Nouvelle déclaration ajoutée.');
    }*/


    public function store(Request $request)
    {
        $validated = $request->validate([
            'OFID' => 'required|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'qte_fab' => 'required|integer|min:0',
            'Mat_prod' => 'required|integer|min:0',
            'Mat_quality' => 'required|integer|min:0',
            'Comment' => 'nullable|string',
            'statut' => 'required|string|in:Planifié,En cours,Réalisé,Suspendu,Clotûré',
        ]);

        $of = DB::table('ofplanning')->where('OFID', $request->OFID)->first();
        if (!$of) {
            return redirect()->route('serigraphie.index')->with('error', 'OF introuvable.');
        }

        // Update the planning table with new status
        DB::table('ofplanning')
            ->where('OFID', $request->OFID)
            ->update(['statut' => $request->statut]);

        SerigraphieDeclaration::create([
            'OFID' => $request->OFID,
            'commande' => $of->commande,
            'client' => $of->client,
            'product' => $of->prod_des,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'qte_fab' => $request->qte_fab,
            'Mat_prod' => $request->Mat_prod,
            'Mat_quality' => $request->Mat_quality,
            'Comment' => $request->Comment,
        ]);

        if ($request->has('qty_nc')) {
            foreach ($request->qty_nc as $i => $qty) {
                SeriQuality::create([
                    'ofid' => $request->OFID,
                    'qty_nc' => $qty,
                    'default' => $request->default[$i] ?? null,
                    'comment' => $request->comment[$i] ?? null,
                ]);
            }
        }

        return redirect()->route('serigraphie.index')->with('success', 'Déclaration enregistrée.');
    }


}
