{{-- resources/views/packing-lists/print.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Packing List #{{ $packingList->id }}</title>

    <style>
       

        /* ---------- RESET & PAGE ---------- */
        *        { box-sizing: border-box; }
        body     { font-family: Arial, sans-serif; margin: 0; padding: 25px; }
        @media print {
            body { margin: 0; }
        }

        /* ---------- LOGO ---------- */
        .header-logo {
            width: 100%;
            max-width: 800px;      /* garde le ratio */
            margin-bottom: 25px;
        }

        /* ---------- HEADER INFO ---------- */
        .header-info        { margin-bottom: 25px; }
        .header-info table  { width: 100%; border-collapse: collapse; font-size: 14px; }
        .header-info td     { padding: 4px 6px; }
        .header-info .red   { color: #d00; }

        .packing-title {
            font-size: 50px;
            font-family: Arial #808080, sans-serif;
            font-weight: bold;
            text-align: center;
            color: transparent;
            -webkit-text-stroke: 1.5px #808080; /* gris */
            text-align: right;
            margin: -20 20px 20px 0; /* haut-droite-bas-gauche */
        }


        /* ---------- ITEMS TABLE ---------- */
        .items-table                    { width: 100%; border-collapse: collapse; }
        .items-table th,
        .items-table td                 { border: 1px solid #000; padding: 5px 6px; text-align: center; }
        .items-table th                 { font-weight: bold; }
        .items-table thead tr:first-child th { background: #E9ECEF; }

        /* ---------- SUMMARY ---------- */
        .summary            { width: 100%; margin-top: 35px; border-collapse: collapse; }
        .summary td         { border: 1px solid #000; padding: 6px 8px; font-weight: bold; text-align: center; }
        .summary .label     { background: #E9ECEF; }

        /* ---------- PRINT BUTTON (facultatif) ---------- */
        .print-btn { display:inline-block; margin-bottom:20px; padding:6px 14px; border:1px solid #666; cursor:pointer; }
        @media print { .print-btn { display: none; } }

        .summary .empty-col {
            width: 80px; /* ou 100px, ajuste comme tu veux */
        }
         .full-width-logo {
            width: 100%;
            display: block;
            margin: 0;
            padding: 0;
            border: none;
        }
        body {
            margin: 0;
            padding: 0;
        }
        .print-btn {
            display: inline-block;
            margin-top: 40px;
            padding: 10px 20px;
            background-color: #05366b;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease;
        }

        .print-btn:hover {
            background-color: #0056b3;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
        
        td.designation-cell {
    text-align: left !important;
    padding-left: 8px;
}
</style>
</head>
<body>
    {{-- LOGO --}}
    <img src="{{ asset('images/pcdesign-header.png') }}" alt="PC Design logo" class="full-width-logo">
    <div class="packing-title">PACKING LIST</div>

    {{-- INFOS TÊTE --}}
    <div class="header-info">
         <h2 style="text-align: center; margin-bottom: 10px; font-size: 22px;">PACKING LIST AVANT CHARGEMENT</h2>

        <table>
            <tr>
                <td><strong>Client : </strong><strong>{{ $packingList->client }}</strong></td>
                <td><strong>Date : </strong><strong>{{ $packingList->date->format('d/m/Y') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Container : </strong><strong>{{ $packingList->container }}</strong></td>
                <td><strong>Proforma : </strong><strong>{{ $packingList->proforma }}</strong></td>
            </tr>
        </table>
    </div>
    {{-- TABLEAU PRINCIPAL --}}
    <table class="items-table">
        <thead>
           <tr>
                <th rowspan="2">PAL N°</th>
                <th rowspan="2">PAL KGS</th>
                <th rowspan="2">DESIGNATION</th>
                <th rowspan="2">QUANTITY</th>
                <th rowspan="2" colspan="5">CONDITIONNEMENT</th>
            </tr>
        </thead>
        <tbody>
            @php
                /* Séparer les items normaux et les items "Vrac" */
                $normalItems = $packingList->items->filter(function ($item) {
                    return $item->pal_no != 0 && $item->pal_no != '0';
                });
                $vracItems = $packingList->items->filter(function ($item) {
                    return $item->pal_no == 0 || $item->pal_no == '0';
                });
                
                /* Regrouper les items normaux par palette */
                $normalGroups = $normalItems->sortBy('pal_no')->groupBy('pal_no');
                
                /* Regrouper les items vrac par palette (même si c'est 0) */
                $vracGroups = $vracItems->sortBy('pal_no')->groupBy('pal_no');
            @endphp

            {{-- Afficher d'abord les palettes normales --}}
            @foreach($normalGroups as $palNo => $rows)
                @php
                    $rowspan = $rows->count();
                    $palKgs  = $rows->first()->pal_kgs;
                @endphp

                @foreach($rows as $idx => $item)
                    <tr>
                        @if($idx === 0)
                            <td rowspan="{{ $rowspan }}">{{ $palNo }}</td>
                        @endif
                        <td>{{ $item->pal_kgs }}</td>

                        <td class="designation-cell">{{ $item->designation }}</td>

                        <td>{{ $item->quantity }}</td>

                        <td>{{ $item->boxes }}</td>
                        <td>{{ $item->designation ? 'BOXES' : '' }}</td>
                        <td>{{ $item->designation ? 'X' : '' }}</td>
                        <td>{{ $item->pieces }}</td>
                        <td>{{ $item->designation ? 'PIECES' : '' }}</td>
                    </tr>
                @endforeach
                {{-- LIGNE VIDE entre groupes sauf après le dernier --}}
                @if (!$loop->last || $vracGroups->count() > 0)
                    <tr><td colspan="9" style="height: 10px; border: none;"></td></tr>
                @endif
            @endforeach

            {{-- Afficher ensuite les items "Vrac" --}}
            @foreach($vracGroups as $palNo => $rows)
                @php
                    $rowspan = $rows->count();
                    $palKgs  = $rows->first()->pal_kgs;
                @endphp

                @foreach($rows as $idx => $item)
                    <tr>
                        @if($idx === 0)
                            <td rowspan="{{ $rowspan }}">Vrac</td>
                        @endif
                        <td>{{ $item->pal_kgs }}</td>

                        <td class="designation-cell">{{ $item->designation }}</td>

                        <td>{{ $item->quantity }}</td>

                        <td>{{ $item->boxes }}</td>
                        <td>{{ $item->designation ? 'BOXES' : '' }}</td>
                        <td>{{ $item->designation ? 'X' : '' }}</td>
                        <td>{{ $item->pieces }}</td>
                        <td>{{ $item->designation ? 'PIECES' : '' }}</td>
                    </tr>
                @endforeach
                {{-- LIGNE VIDE entre groupes sauf après le dernier --}}
                @if (!$loop->last)
                    <tr><td colspan="9" style="height: 10px; border: none;"></td></tr>
                @endif
            @endforeach
        </tbody>
    </table>

    {{-- BLOC RÉCAPITULATIF --}}
    @php
        $items        = $packingList->items;
        $totalPieces  = $items->sum('quantity');
        $totalBoxes   = $items->sum('boxes');
        $totalPallets = $items->filter(function ($item) {
            return $item->pal_no != 0 && $item->pal_no != '0'; // Exclure les pal_no 0
        })->unique('pal_no')->count();
        $totalNetW    = $items->sum('pal_kgs');
    @endphp

    <table class="summary">
        <tr>
            <td class="label">TOTAL NET WEIGHT</td>
            <td class="empty-col"></td>
            <td class="label">KGS</td>
            <td class="label">TOTAL NUMBER OF PIECES</td>
            <td>{{ number_format($totalPieces, 0, ',', ' ') }}</td>
        </tr>
        <tr>
            <td class="label">TOTAL GROSS WEIGHT</td>
            <td class="empty-col"></td>
            <td></td>
            <td class="label">TOTAL NUMBER OF BOXES</td>
            <td>{{ number_format($totalBoxes, 0, ',', ' ') }}</td>
        </tr>
        <tr>
            <td class="label">CONTAINER</td>
            <td class="empty-col"></td>
            <td></td>
            <td class="label">TOTAL NUMBER OF PALLETS</td>
            <td>{{ $totalPallets }}</td>
        </tr>
    </table>

      {{-- Facultatif : bouton pour lancer l'impression depuis le navigateur --}}
    <span class="print-btn" onclick="window.print()">🖨️Imprimer</span>


</body>
</html>