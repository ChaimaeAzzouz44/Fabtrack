<?php

namespace App\Http\Controllers;

use App\Models\PackingList;
use App\Models\PackingListItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PackingListExport;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\BoxQuantity;

class PackingListController extends Controller
{    public function index()
    {
                // Récupérer toutes les packing lists avec les items triés par pal_no
                $packingLists = PackingList::with([
            'items' => function ($query) {
                $query->orderBy('pal_no');
            },
            'clientModel'
        ])->orderBy('created_at', 'desc')->get();

            


        // Retourner la vue avec les packing lists triées par les items
        return view('packing-lists.index', compact('packingLists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('packing-lists.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'container' => 'required|string|max:255',
            'client' => 'required|string|max:255',
            'proforma' => 'required|string|max:255',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.pal_no' => 'required|string|max:255',
            'items.*.pal_kgs' => 'nullable|numeric|min:0',
            'items.*.designation' => 'required|string|max:255',
            'items.*.quantity' => 'nullable|integer|min:0',
            'items.*.boxes' => 'nullable|integer|min:0',
            'items.*.pieces' => 'nullable|integer|min:0',
            'items.*.type_pal' => 'nullable|in:_,ER',

        ]);

        try {
            DB::beginTransaction();

            $packingList = PackingList::create([
                'container' => $request->container,
                'client' => $request->client,
                'proforma' => $request->proforma,
                'date' => $request->date,
            ]);

            foreach ($request->items as $item) {
                $packingList->items()->create([
                    'pal_no' => $item['pal_no'],
                    'pal_kgs' => $item['pal_kgs'],
                    'designation' => $item['designation']?? null,
                    'quantity' => $item['quantity']?? null,
                    'boxes' => $item['boxes']?? null,
                    'pieces' => $item['pieces']?? null,
                    'type_pal' => $item['type_pal'] ?? '_',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Packing list created successfully',
                'data' => $packingList->load('items')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating packing list: ' . $e->getMessage()
            ], 500);
        }
    }

   
    
     public function show(string $id)
{
    $packingList = PackingList::with([
        'items' => fn($query) => $query->orderBy('pal_no'),
        'clientModel' 
    ])->findOrFail($id);

    return view('packing-lists.show', compact('packingList'));
}

    public function edit(string $id)
    {
        $packingList = PackingList::with(['items' => function ($query) {
            $query->orderBy('pal_no'); // Tri des items par pal_no
        }])->findOrFail($id);

        return view('packing-lists.edit', compact('packingList'));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $packingList = PackingList::findOrFail($id);

        $request->validate([
            'container' => 'required|string|max:255',
            'client' => 'required|string|max:255',
            'proforma' => 'required|string|max:255',
            'date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.pal_no' => 'required|string|max:255',
            'items.*.pal_kgs' => 'nullable|numeric|min:0',
            'items.*.designation' => 'required|string|max:255',
            'items.*.quantity' => 'nullable|integer|min:0',
            'items.*.boxes' => 'nullable|integer|min:0',
            'items.*.pieces' => 'nullable|integer|min:0',
            'items.*.type_pal' => 'nullable|in:_,ER',

        ]);

        try {
            DB::beginTransaction();

            // Delete items marked for deletion
            $deletedIds = array_filter(explode(',', $request->input('deleted_items', '')));
            if (!empty($deletedIds)) {
                \App\Models\PackingListItem::whereIn('id', $deletedIds)->delete();
            }

            // Mettre à jour les informations de la packing list
            $packingList->update([
                'container' => $request->container,
                'client' => $request->client,
                'proforma' => $request->proforma,
                'date' => $request->date,
            ]);

            // Update or create items by ID, not by index
            foreach ($request->items as $itemData) {
                if (isset($itemData['id'])) {
                    // Update existing item
                    $existingItem = \App\Models\PackingListItem::find($itemData['id']);
                    if ($existingItem) {
                        $existingItem->update([
                            'pal_no' => $itemData['pal_no'],
                            'pal_kgs' => $itemData['pal_kgs'],
                            'designation' => $itemData['designation'] ?? null,
                            'quantity' => $itemData['quantity'] ?? null,
                            'boxes' => $itemData['boxes'] ?? null,
                            'pieces' => $itemData['pieces'] ?? null,
                            'type_pal' => $itemData['type_pal'] ?? '_',
                        ]);
                    }
                } else {
                    // Create new item
                    $packingList->items()->create([
                        'pal_no' => $itemData['pal_no'],
                        'pal_kgs' => $itemData['pal_kgs'],
                        'designation' => $itemData['designation'] ?? null,
                        'quantity' => $itemData['quantity'] ?? null,
                        'boxes' => $itemData['boxes'] ?? null,
                        'pieces' => $itemData['pieces'] ?? null,
                        'type_pal' => $itemData['type_pal'] ?? '_',
                    ]);
                }
            }

            // Valider et récupérer tous les items
            $packingList->items()->orderBy('pal_no')->get();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Packing list updated successfully',
                'data' => $packingList->load('items')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error updating packing list: ' . $e->getMessage()
            ], 500);
        }
    }
    public function destroy(string $id): JsonResponse
    {
        try {
            $packingList = PackingList::findOrFail($id);
            $packingList->delete();

            return response()->json([
                'success' => true,
                'message' => 'Packing list deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting packing list: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export packing list to Excel
     */
    public function exportExcel(string $id)
    {
        $packingList = PackingList::with('items')->findOrFail($id);
        $filename = 'packing_list_' . $packingList->id . '_' . date('Y-m-d') . '.xlsx';
        
        return Excel::download(new PackingListExport($packingList), $filename);
    }

    /**
     * Print packing list
     */
    public function print(string $id)
    {
        $packingList = PackingList::with('items')->findOrFail($id);
        return view('packing-lists.print', compact('packingList'));
    }
   
    public function searchProducts(Request $request): JsonResponse
    {
        $query = $request->get('q');

        $products = Product::whereNotNull('product_name')
            ->where('product_name', 'like', "%{$query}%")
            ->distinct()
            ->orderBy('product_name')
            ->limit(10)
            ->pluck('product_name');

        return response()->json($products);
    }
    public function getContainedQuantity(Request $request): JsonResponse
    {
        \Log::info('✅ getContainedQuantity appelé !');

        $productName = $request->get('name');

        try {
            \Log::info("🔎 Recherche pour le produit : " . $productName);

            $quantity = BoxQuantity::where('product_name', $productName)->value('contained_quantity');

            return response()->json([
                'contained_quantity' => $quantity ?? 0
            ]);
        } catch (\Exception $e) {
            \Log::error("💥 Erreur getContainedQuantity : " . $e->getMessage());

            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

       public function getDesignations(Request $request)
{
    $search = $request->get('q', '');
    
    if (strlen($search) < 2) {
        return response()->json([]);
    }
    
    try {
        // Méthode directe avec DB
        $results = DB::table('clients')
            ->where('designation', 'LIKE', "%{$search}%")
            ->whereNotNull('designation')
            ->where('designation', '!=', '')
            ->orderBy('designation')
            ->limit(10)
            ->pluck('designation');
        
        return response()->json($results);
        
    } catch (\Exception $e) {
        // En cas d'erreur, retourner des données de test
        $testData = [
            'Client A - Casablanca',
            'Client B - Rabat',
            'Société XYZ - Export',
            'Entreprise ABC - Import'
        ];
        
        $filtered = array_filter($testData, function($item) use ($search) {
            return stripos($item, $search) !== false;
        });
        
        return response()->json(array_values($filtered));
    }
}

 

}
