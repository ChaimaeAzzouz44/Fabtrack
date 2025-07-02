<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\PackingList;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
/* … keep the rest of your use-statements … */

class PackingListExport implements FromArray, WithHeadings, WithTitle, WithEvents
{
    protected PackingList $packingList;

    public function __construct(PackingList $packingList)
    {
        $this->packingList = $packingList;
    }

    /* ---------------------------------------------------------------------------------
     | 1.  HEADINGS
     |----------------------------------------------------------------------------------
     | WithHeadings should only return the *second* header line – the one Excel will treat
     | as the "real" table header.  The first header line (the group labels you see in
     | row 10 of the screenshot) is built later in the AfterSheet event.
     */
    public function headings(): array
    {
        //return ['PAL N°', 'PAL KGS', 'DESIGNATION', 'QUANTITY', 'NBR BOXES', 'BOXES', 'X', 'NBR PIECES', 'PIECES'];
        return [];
    }
    
 
    /* ---------------------------------------------------------------------------------
     | 2.  AFTER-SHEET EVENT
     |--------------------------------------------------------------------------------*/
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet;
                $rowHeaderTop = 10;        // first header line  (group titles)
                $rowHeaderBot = $rowHeaderTop + 1;   // second header line (sub-titles)

                /* ---------------- A) TOP-OF-PAGE TITLES ---------------- */
                // BIG "PACKING LIST"
                // Titre PACKING LIST (ligne 2)
                $sheet->mergeCells('E2:J2')->setCellValue('E2', 'PACKING LIST');
                $style = $sheet->getStyle('E2');
                $style->getFont()
                    ->setName('Arial Black')
                    ->setSize(28)
                    ->setBold(true)
                    ->getColor()->setRGB('808080'); // Gris
                $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);




                // Alignement centré
                $style->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Bordure épaisse autour
                //$style->getBorders()->getOutline()->setBorderStyle(Border::BORDER_MEDIUM);

                // Pas de remplissage (transparent = aucun remplissage appliqué)
                //$style->getFill()->setFillType(Fill::FILL_NONE);
                //$style->getFill()->getStartColor()->setRGB('FFFFFF'); // White = visually transparent


                // "CONTAINER : H.C"  (value in red)
                $sheet->setCellValue('D4', 'CONTAINER :');
                $sheet->setCellValue('E4', $this->packingList->container);
                $sheet->getStyle('D4')->getFont()->setBold(true);

                $sheet->getStyle('E4')->getFont()->getColor()->setRGB('FF0000');

                // Sub-titles
                $sheet->mergeCells('E5:J5')->setCellValue('E5', 'PACKING LIST AVANT CHARGEMENT');
                $sheet->getStyle('E5')->getFont()->setBold(true);

                $sheet->mergeCells('E6:J6')->setCellValue('E6', 'PROFORMA N° : ' . $this->packingList->proforma);
                $sheet->getStyle('E6')->getFont()->setBold(true);

                $sheet->mergeCells('H8:J8')->setCellValue('H8', 'DATE: ' . $this->packingList->date?->format('d/m/Y'));
                $sheet->getStyle('H8')->getFont()->setBold(true);


                // Client / palette reference
                $sheet->mergeCells('A5:C5')
                      ->setCellValue('A5', ($this->packingList->client ?? ''));
                $sheet->getStyle('A5')->getFont()->setBold(true);
            

                /* ---------------- B) TABLE HEADER LINES ---------------- */
                // First we insert an extra line so Excel places the headings returned
                // by headings() on row 11 (i.e. $rowHeaderBot).
                $sheet->insertNewRowBefore($rowHeaderTop, 1);

                 // Group heading "CONDITIONNEMENT"
                
                $sheet->mergeCells("E{$rowHeaderTop}:I{$rowHeaderTop}")
                ->setCellValue("E{$rowHeaderTop}", "CONDITIONNEMENT");   // saut de ligne

               

                // Merge vertical headers so they span two rows
                foreach (['A','B','C','D'] as $col) {
                    $sheet->mergeCells("{$col}{$rowHeaderTop}:{$col}{$rowHeaderBot}");
                } 

                // Make "PAL" & "KGS" display on two lines -> wrap text
                $sheet->setCellValue("A{$rowHeaderTop}", "PAL\nN°")
                      ->setCellValue("B{$rowHeaderTop}", "PAL\nKGS");
                $sheet->getStyle("A{$rowHeaderTop}:B{$rowHeaderTop}")
                      ->getFont()->getColor()->setRGB('FF0000');      // red text
                $sheet->getStyle("A{$rowHeaderTop}:B{$rowHeaderBot}")
                      ->getAlignment()->setWrapText(true);
                // DESIGNATION + QUANTITY à 2 lignes, rouges, centrés
                $sheet->setCellValue("C{$rowHeaderTop}", "DESIGNATION");
                $sheet->setCellValue("D{$rowHeaderTop}", "QUANTITY");

                $sheet->getStyle("C{$rowHeaderTop}:D{$rowHeaderTop}")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => '000000'] // rouge
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                        'wrapText'   => true
                    ]
                ]);

                

                // Fusion verticale (comme PAL N°)
                $sheet->mergeCells("C{$rowHeaderTop}:C{$rowHeaderBot}");
                $sheet->mergeCells("D{$rowHeaderTop}:D{$rowHeaderBot}");



                // Horizontal & vertical centring
                $sheet->getStyle("A{$rowHeaderTop}:I{$rowHeaderBot}")->applyFromArray([
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'font' => ['bold' => true],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                        // thick top border like in screenshot
                        'top' => ['borderStyle' => Border::BORDER_MEDIUM]
                    ]
                ]);

                /* ---------------- C) DATA RANGE STYLING ---------------- */
                $firstDataRow = $rowHeaderBot + 1;
                $lastDataRow  = $firstDataRow + count($this->packingList->items) - 1;

                if ($lastDataRow >= $firstDataRow) {
                    $sheet->getStyle("A{$firstDataRow}:I{$lastDataRow}")
                          ->applyFromArray([
                              'alignment' => [
                                  'horizontal' => Alignment::HORIZONTAL_CENTER,
                                  'vertical'   => Alignment::VERTICAL_CENTER,
                              ],
                              'borders' => [
                                  'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                              ],
                          ]);
                }

                // Fusionner les cellules de PAL N° et PAL KGS pour les valeurs répétées
                $currentPal = null;
                $startRow = $firstDataRow;

                for ($row = $firstDataRow; $row <= $lastDataRow + 1; $row++) {
                    $palValue = $sheet->getCell("A{$row}")->getValue(); // colonne PAL N°

                    if ($palValue !== $currentPal) {
                        if ($row - 1 > $startRow) {
                            // Fusion verticale si plusieurs lignes avec la même valeur
                            $sheet->mergeCells("A{$startRow}:A" . ($row - 1));
                            //$sheet->mergeCells("B{$startRow}:B" . ($row - 1));
                        }

                        $currentPal = $palValue;
                        $startRow = $row;
                    }
                }

                
                /* ---------------- E) SUMMARY  BLOCK  ---------------- */
                $summaryRow      = $lastDataRow + 2;
                $items           = $this->packingList->items;

                $totalPieces      = $items->sum('pieces');
                $totalBoxes       = $items->sum('boxes');
                $totalPallets     = $items->whereNotNull('pal_no')->unique('pal_no')->count();
                $totalNetWeight   = $items->sum('pal_kgs');
                $totalGrossWeight = $totalNetWeight;

                // Ligne 1 : TOTAL NET WEIGHT
                 // Ligne 1 : TOTAL NET WEIGHT
                $sheet->mergeCells("A{$summaryRow}:C{$summaryRow}")
                    ->setCellValue("A{$summaryRow}", 'TOTAL NET WEIGHT');
                $sheet->setCellValue("E{$summaryRow}", 'KGS');                    // ← décale d'une colonne
                $sheet->mergeCells("F{$summaryRow}:G{$summaryRow}");              // ← idem
                $sheet->setCellValue("F{$summaryRow}", 'TOTAL NUMBER OF PIECES');
                $sheet->setCellValue("H{$summaryRow}", $totalPieces);             // ← idem


                // Ligne 2 : TOTAL GROSS WEIGHT
                 $row = $summaryRow + 1;           // juste pour alléger la lecture


                $sheet->mergeCells("A{$row}:C{$row}")
                    ->setCellValue("A{$row}", 'TOTAL GROSS WEIGHT');

                $sheet->setCellValue("D{$row}", ''); // colonne vide entre E et G

                $sheet->mergeCells("F{$row}:G{$row}")
                    ->setCellValue("F{$row}", 'TOTAL NUMBER OF BOXES');

                $sheet->setCellValue("H{$row}", $totalBoxes);

                // Ligne 3 : CONTAINER
                $row = $summaryRow + 2;

                $sheet->mergeCells("A{$row}:C{$row}")
                    ->setCellValue("A{$row}", 'CONTAINER');

                $sheet->setCellValue("D{$row}", ''); // colonne vide

                $sheet->mergeCells("F{$row}:G{$row}")
                    ->setCellValue("F{$row}", 'TOTAL NUMBER OF PALLETS');

                $sheet->setCellValue("H{$row}", $totalPallets);



                // Style du bloc
                $sheet->getStyle("A{$summaryRow}:H" . ($summaryRow+2))->applyFromArray([
                    'font' => ['bold' => true],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                    ],
                ]);
                $sheet->getStyle("A{$row}")->getAlignment()
                 ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);




                /* ---------------- D) GENERAL CLEAN-UP ---------------- */
                foreach (range('A', 'J') as $col) {        // auto-width
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }

    public function array(): array
    {
        // Add empty rows for the header information
        $headerRows = array_fill(0, 10, ['','','','','','','','','']);
        
        // Add the actual data rows
        $dataRows = $this->packingList->items
            ->sortBy('pal_no')
            ->values() // Reindex après le tri
            ->map(function ($item) {
            $boxes = $item->boxes ?? '';
            $pieces = $item->pieces ?? '';

         // 1) On nettoie la désignation pour savoir si la ligne est « vide » ou pas
        $designation = trim($item->designation ?? '');

        // 2) Les deux libellés ne s’affichent que si la désignation n’est pas vide
        $boxesLabel  = $designation !== '' ? ' BOXES'  : '';
        $piecesLabel = $designation !== '' ? ' PIECES' : '';
        $xLabel      = $designation !== '' ? 'X'       : '';
            
            return [
                $item->pal_no      ?? '',   // PAL N°
                $item->pal_kgs     ?? '',   // PAL KGS
                $designation,              // DESIGNATION
                $item->quantity    ?? '',   // QUANTITY
                $item->boxes       ?? '',   // NBR BOXES
                $boxesLabel,               // BOXES (conditionnel)
                $xLabel,                     // X (conditionnel)
                $item->pieces      ?? '',   // NBR PIECES
                $piecesLabel               // PIECES (conditionnel)
            ];
        })->toArray();

        // Combine header rows and data rows
        return array_merge($headerRows, $dataRows);
    }

    public function title(): string
    {
        return 'Packing List';
    }
}
