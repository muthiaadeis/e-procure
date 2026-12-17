<x-print-layout
    :title="$purchaseRequest->no_request . ' — Purchase Request'"
    subtitle="Purchase Request Management"
    docType="Purchase Request"
    :docNumber="$purchaseRequest->no_request"
    footerModule="Purchase Request Management"
    :compactTable="true"
>
    <div class="meta-card">
        <div class="meta">
            <div><label>Request No</label><strong>{{ $purchaseRequest->no_request }}</strong></div>
            <div><label>Date</label><strong>{{ $purchaseRequest->date?->format('d-m-Y') ?? '-' }}</strong></div>
            <div><label>Title</label><strong>{{ $purchaseRequest->title ?: '-' }}</strong></div>
            <div><label>Job Location</label><strong>{{ $purchaseRequest->job_location ?? '-' }}</strong></div>
            <div><label>Client</label><strong>{{ $purchaseRequest->client ?? '-' }}</strong></div>
            <div><label>Charge To</label><strong>{{ $purchaseRequest->charge_to ?? '-' }}</strong></div>
            <div><label>Job No</label><strong>{{ $purchaseRequest->job_no ?? '-' }}</strong></div>
            <div><label>Location Project</label><strong>{{ $purchaseRequest->location_project ?? '-' }}</strong></div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th class="num">No</th>
                <th>Description</th>
                <th>Line Item</th>
                <th class="qty">Qty</th>
                <th class="unit">Unit</th>
                <th class="price">Price</th>
                <th class="total">Total Price</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseRequest->items as $item)
                <tr>
                    <td class="num">{{ $item->line_no }}</td>
                    <td class="wrap">{{ $item->description }}</td>
                    <td class="wrap">
                        {{ $item->line_table ?? '-' }}
                        @if($item->line_sub_table)
                            <br><span style="color:#64748b;">{{ $item->line_sub_table }}</span>
                        @endif
                    </td>
                    <td class="qty">{{ rtrim(rtrim(number_format((float) $item->qty, 2, '.', ''), '0'), '.') }}</td>
                    <td class="unit">{{ $item->unit }}</td>
                    <td class="price">{{ number_format((float) $item->price, 0, ',', '.') }}</td>
                    <td class="total">{{ number_format((float) $item->total_price, 0, ',', '.') }}</td>
                    <td class="wrap">{{ $item->remarks ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td>Subtotal</td>
                <td>Rp {{ number_format((float) $purchaseRequest->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($purchaseRequest->use_ppn)
                <tr>
                    <td>PPN {{ rtrim(rtrim(number_format((float) $purchaseRequest->ppn_percent, 2, '.', ''), '0'), '.') }}%</td>
                    <td>Rp {{ number_format((float) $purchaseRequest->ppn_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="total">
                <td>Grand Total</td>
                <td>Rp {{ number_format((float) $purchaseRequest->grand_total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    @if($purchaseRequest->note)
        <div class="note-box">
            <label>Note</label>
            {{ $purchaseRequest->note }}
        </div>
    @endif

    <div class="signatures">
        @foreach($purchaseRequest->approvals as $approval)
            <x-print-approval-box :approval="$approval" />
        @endforeach
    </div>
</x-print-layout>
