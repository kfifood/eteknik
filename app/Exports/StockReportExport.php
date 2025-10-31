<?php

namespace App\Exports;

namespace App\Exports;

use App\Models\ItemStock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = ItemStock::with(['item.unit', 'item.category', 'creator']);

        // Apply filters sama seperti di index - PERBAIKI VARIABLE DISINI
        if (!empty($this->filters['search'])) {
            $query->where(function($q) {
                $q->where('document_number', 'like', '%' . $this->filters['search'] . '%')
                  ->orWhere('notes', 'like', '%' . $this->filters['search'] . '%')
                  ->orWhereHas('item', function($itemQuery) {
                      $itemQuery->where('code', 'like', '%' . $this->filters['search'] . '%')
                               ->orWhere('name', 'like', '%' . $this->filters['search'] . '%');
                  });
            });
        }

        if (!empty($this->filters['type'])) {
            $query->where('type', $this->filters['type']);
        }

        if (!empty($this->filters['item_id'])) {
            $query->where('item_id', $this->filters['item_id']);
        }

        if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
            $query->whereBetween('date', [$this->filters['start_date'], $this->filters['end_date']]);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Date',
            'Document Number',
            'Item Code',
            'Item Name', 
            'Category',
            'Transaction Type',
            'Quantity',
            'Unit',
            'Current Stock',
            'Notes',
            'Created By',
            'Created At'
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->date ? $transaction->date->format('d/m/Y') : '-',
            $transaction->document_number ?? '-',
            $transaction->item->code ?? '-',
            $transaction->item->name ?? '-',
            $transaction->item->category->name ?? '-',
            $this->getTypeLabel($transaction->type),
            $transaction->quantity,
            $transaction->item->unit->abbreviation ?? 'unit',
            $transaction->item->current_stock ?? 0,
            $transaction->notes ?? '-',
            $transaction->creator->full_name ?? '-',
            $transaction->created_at ? $transaction->created_at->format('d/m/Y H:i') : '-'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Auto size columns
        foreach(range('A', 'L') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        return [
            // Style untuk header row
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4361EE']
                ]
            ],
        ];
    }

    private function getTypeLabel($type)
    {
        $types = [
            'opening_balance' => 'Opening Balance',
            'purchase' => 'Purchase', 
            'usage' => 'Usage',
            'adjustment' => 'Adjustment'
        ];

        return $types[$type] ?? $type;
    }
}