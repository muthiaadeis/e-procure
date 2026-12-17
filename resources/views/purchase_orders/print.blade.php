<x-print-layout
    :title="$purchaseOrder->po_no . ' — Purchase Order'"
    subtitle="Purchase Order Management"
    docType="Purchase Order No"
    :docNumber="$purchaseOrder->po_no"
    footerModule="Purchase Order Management"
    :compactTable="true"
>
    <div class="supplier-order">
        <div><label>Our Reference</label><strong>{{ $purchaseOrder->our_reference ?? '-' }}</strong></div>
        <div><label>Supplier No</label><strong>{{ $purchaseOrder->supplier_no ?? '-' }}</strong></div>
        <div><label>Our Order Date</label><strong>{{ $purchaseOrder->our_order_date?->format('d-m-Y') ?? '-' }}</strong></div>
        <div><label>Revision</label><strong>{{ $purchaseOrder->revision ?? '-' }}</strong></div>
    </div>

    <div class="addr-grid">
        <div class="addr-box">
            <label>To</label>
            <p>{{ $purchaseOrder->to_address ?? '-' }}</p>
            <label>Attn</label>
            <p>{{ $purchaseOrder->attn ?? '-' }}</p>
        </div>
        <div class="addr-box">
            <label>Invoice Address</label>
            <p>{{ $purchaseOrder->invoice_address ?? '-' }}</p>
        </div>
    </div>

    <div class="addr-grid">
        <div class="addr-box">
            <label>Subject</label>
            <p>{{ $purchaseOrder->subject ?? '-' }}</p>
            <label>Project Description</label>
            <p>{{ $purchaseOrder->project_description ?? '-' }}</p>
            <label>Contact Number</label>
            <p>{{ $purchaseOrder->contact_number ?? '-' }}</p>
            <label>Client</label>
            <p>{{ $purchaseOrder->client ?? '-' }}</p>
            @if($purchaseOrder->charge_to)
                <label>Charge To</label>
                <p>{{ $purchaseOrder->charge_to }}</p>
            @endif
        </div>
        <div class="addr-box">
            <label>Final Delivery Address</label>
            <p>{{ $purchaseOrder->final_delivery_address ?? '-' }}</p>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th class="num">No</th>
                <th>Description</th>
                <th class="qty">Qty</th>
                <th class="uom">UOM</th>
                <th class="brand">Brand</th>
                <th class="price">Unit Price</th>
                <th class="total">Total Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($purchaseOrder->items as $item)
                <tr>
                    <td class="num">{{ $item->line_no }}</td>
                    <td class="preline">{{ $item->description }}</td>
                    <td class="qty">{{ rtrim(rtrim(number_format((float) $item->qty, 2, '.', ''), '0'), '.') }}</td>
                    <td class="uom">{{ $item->uom }}</td>
                    <td class="brand wrap">{{ $item->brand ?? '-' }}</td>
                    <td class="price">{{ number_format((float) $item->price, 0, ',', '.') }}</td>
                    <td class="total">{{ number_format((float) $item->total_price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td>Total</td>
                <td>Rp {{ number_format((float) $purchaseOrder->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($purchaseOrder->use_ppn)
                <tr>
                    <td>PPN {{ rtrim(rtrim(number_format((float) $purchaseOrder->ppn_percent, 2, '.', ''), '0'), '.') }}%</td>
                    <td>Rp {{ number_format((float) $purchaseOrder->ppn_amount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="total">
                <td>Grand Total</td>
                <td>Rp {{ number_format((float) $purchaseOrder->grand_total, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="signatures">
        @foreach($purchaseOrder->approvals as $approval)
            <x-print-approval-box :approval="$approval" />
        @endforeach
    </div>

    <div class="vendor-acceptance">
        <h3>Vendor Acceptance</h3>
        <div class="grid">
            <div class="box">
                <div class="sig-space"></div>
                <label>Signature &amp; Company Stamp</label>
            </div>
            <div class="box">
                <div class="sig-space"></div>
                <label>Name &amp; Position</label>
            </div>
            <div class="box">
                <div class="sig-space"></div>
                <label>Date</label>
            </div>
        </div>
    </div>
</x-print-layout>
