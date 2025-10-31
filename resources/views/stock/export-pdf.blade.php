<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Report - {{ date('d/m/Y') }}</title>
    <style>
        /* Modern CSS untuk PDF yang diperbaiki */
        @page {
            margin: 15px;
            size: landscape;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.3;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }
        
        .header-section {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px 0;
            border-bottom: 3px solid #4361EE;
        }
        
        .company-name {
            font-size: 20px;
            font-weight: 700;
            color: #4361EE;
            margin-bottom: 5px;
        }
        
        .report-title {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin: 5px 0;
        }
        
        .report-subtitle {
            font-size: 14px;
            color: #718096;
            margin: 0;
        }
        
        .filters-section {
            background: #f7fafc;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            border-left: 4px solid #4361EE;
        }
        
        .filters-title {
            font-size: 14px;
            font-weight: 600;
            color: #4361EE;
            margin: 0 0 8px 0;
        }
        
        .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        
        .filter-tag {
            background: #4361EE;
            color: white;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
        }
        
        .summary-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        .summary-card {
            flex: 1;
            padding: 12px;
            border-radius: 6px;
            text-align: center;
            color: white;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .summary-card.primary { background: #4361EE; }
        .summary-card.success { background: #4CC9F0; }
        .summary-card.warning { background: #F72585; }
        .summary-card.info { background: #7209B7; }
        
        .summary-card .number {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 3px;
        }
        
        .summary-card .label {
            font-size: 10px;
            opacity: 0.9;
        }
        
        .table-container {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 10px;
        }
        
        .table-container thead th {
            background: #4361EE;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-weight: 600;
            border: none;
            font-size: 10px;
        }
        
        .table-container tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .table-container tbody td {
            padding: 6px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        
        .badge {
            padding: 3px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: 600;
            color: white;
            display: inline-block;
        }
        
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
        .badge-warning { background-color: #ffc107; color: #000; }
        .badge-secondary { background-color: #6c757d; }
        .badge-info { background-color: #17a2b8; }
        
        .text-success { color: #28a745; font-weight: 600; }
        .text-danger { color: #dc3545; font-weight: 600; }
        .text-warning { color: #ffc107; font-weight: 600; }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #718096;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        /* Compact styling untuk menghemat ruang */
        .compact-table td {
            padding: 4px 6px;
        }
    </style>
</head>
<body>
    <div class="header-section">
        <div class="company-name">STOCK MANAGEMENT SYSTEM</div>
        <h1 class="report-title">STOCK TRANSACTIONS REPORT</h1>
        <div class="report-subtitle">Generated on: {{ date('d/m/Y H:i:s') }}</div>
    </div>
    
    @if(count($filters) > 0)
    <div class="filters-section">
        <div class="filters-title">📅 APPLIED FILTERS</div>
        <div class="filter-tags">
            @if(!empty($filters['search']))
                <span class="filter-tag">Search: "{{ $filters['search'] }}"</span>
            @endif
            @if(!empty($filters['type']))
                <span class="filter-tag">Type: {{ ucfirst(str_replace('_', ' ', $filters['type'])) }}</span>
            @endif
            @if(!empty($filters['item_id']))
                @php
                    $item = \App\Models\Item::find($filters['item_id']);
                @endphp
                @if($item)
                    <span class="filter-tag">Item: {{ $item->code }}</span>
                @endif
            @endif
            @if(!empty($filters['start_date']) && !empty($filters['end_date']))
                <span class="filter-tag">Date: {{ $filters['start_date'] }} to {{ $filters['end_date'] }}</span>
            @endif
        </div>
    </div>
    @endif
    
    <div class="summary-section">
        <div class="summary-card primary">
            <div class="number">{{ $stockTransactions->count() }}</div>
            <div class="label">TOTAL TRANSACTIONS</div>
        </div>
        <div class="summary-card success">
            <div class="number">{{ $stockTransactions->where('quantity', '>', 0)->count() }}</div>
            <div class="label">STOCK IN</div>
        </div>
        <div class="summary-card warning">
            <div class="number">{{ $stockTransactions->where('quantity', '<', 0)->count() }}</div>
            <div class="label">STOCK OUT</div>
        </div>
        <div class="summary-card info">
            <div class="number">{{ $stockTransactions->groupBy('item_id')->count() }}</div>
            <div class="label">UNIQUE ITEMS</div>
        </div>
    </div>
    
    <table class="table-container compact-table">
        <thead>
            <tr>
                <th width="3%">#</th>
                <th width="8%">DATE</th>
                <th width="12%">DOCUMENT NO.</th>
                <th width="10%">ITEM CODE</th>
                <th width="15%">ITEM NAME</th>
                <th width="10%">CATEGORY</th>
                <th width="10%">TYPE</th>
                <th width="6%">QTY</th>
                <th width="6%">UNIT</th>
                <th width="8%">CHANGE</th>
                <th width="8%">CURRENT</th>
                <th width="8%">MIN</th>
                <th width="6%">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stockTransactions as $index => $transaction)
            @php
                $quantity = $transaction->quantity;
                $isIn = $quantity > 0;
                $currentStock = $transaction->item->current_stock ?? 0;
                $minStock = $transaction->item->min_stock ?? 0;
                $isLowStock = $currentStock < $minStock;
                $unitAbbr = $transaction->item->unit->abbreviation ?? 'unit';
                
                // Type badge classes
                $typeBadgeClass = [
                    'opening_balance' => 'badge-secondary',
                    'purchase' => 'badge-success',
                    'usage' => 'badge-danger',
                    'adjustment' => 'badge-warning'
                ][$transaction->type] ?? 'badge-info';
                
                $typeLabel = [
                    'opening_balance' => 'Opening',
                    'purchase' => 'Purchase',
                    'usage' => 'Usage',
                    'adjustment' => 'Adjust'
                ][$transaction->type] ?? $transaction->type;
            @endphp
            <tr>
                <td><strong>{{ $index + 1 }}</strong></td>
                <td>{{ $transaction->date->format('d/m/Y') }}</td>
                <td><strong>{{ $transaction->document_number }}</strong></td>
                <td><strong>{{ $transaction->item->code ?? '-' }}</strong></td>
                <td>{{ Str::limit($transaction->item->name ?? '-', 25) }}</td>
                <td>{{ $transaction->item->category->name ?? '-' }}</td>
                <td><span class="badge {{ $typeBadgeClass }}">{{ $typeLabel }}</span></td>
                <td>{{ abs($quantity) }}</td>
                <td>{{ $unitAbbr }}</td>
                <td class="{{ $isIn ? 'text-success' : 'text-danger' }}">
                    <strong>{{ $isIn ? '+' : '' }}{{ $quantity }}</strong>
                </td>
                <td class="{{ $isLowStock ? 'text-warning' : '' }}">
                    {{ $currentStock }}
                </td>
                <td>{{ $minStock }}</td>
                <td>
                    @if($isLowStock)
                        <span class="badge badge-danger">LOW</span>
                    @else
                        <span class="badge badge-success">OK</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p><strong>Stock Management System</strong> | Page 1 of 1 | Generated on {{ date('d/m/Y H:i:s') }}</p>
        <p>Total Records: {{ $stockTransactions->count() }} | This is an automated report.</p>
    </div>
</body>
</html>