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
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $packingLists = PackingList::with('items')->orderBy('created_at', 'desc')->get();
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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $packingList = PackingList::with('items')->findOrFail($id);
        return view('packing-lists.show', compact('packingList'));
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $packingList = PackingList::with('items')->findOrFail($id);
        return view('packing-lists.edit', compact('packingList'));
    }

    /**
     * Update the specified resource in storage.
     */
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
        ]);

        try {
            DB::beginTransaction();

            $packingList->update([
                'container' => $request->container,
                'client' => $request->client,
                'proforma' => $request->proforma,
                'date' => $request->date,
            ]);

            // Delete existing items and create new ones
            $packingList->items()->delete();

            foreach ($request->items as $item) {
                $packingList->items()->create([
                    'pal_no' => $item['pal_no'],
                    'pal_kgs' => $item['pal_kgs'],
                    'designation' => $item['designation']?? null,
                    'quantity' => $item['quantity']?? null,
                    'boxes' => $item['boxes']?? null,
                    'pieces' => $item['pieces']?? null,
                ]);
            }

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

    /**
     * Remove the specified resource from storage.
     */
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
        $productName = $request->get('name');

        $quantity = BoxQuantity::where('product_name', $productName)->value('contained_quantity');

        return response()->json([
            'contained_quantity' => $quantity ?? 0
        ]);
    }


 

}
