<x-print-layout
    :title="$rlp->no_rlp . ' — RRP'"
    subtitle="Local Purchase / RRP Management"
    docType="Request &amp; Revenue Purchase Part"
    :docNumber="$rlp->no_rlp"
    footerModule="RRP Management"
    :compactTable="true"
>
    <div class="meta-card">
        <div class="meta">
            <div>
                <label>No RRP</label>
                <strong>{{ $rlp->no_rlp }}</strong>
            </div>
            <div>
                <label>Prepare Date</label>
                <strong>{{ $rlp->date ? $rlp->date->format('d-m-Y') : '-' }}</strong>
            </div>
            <div>
                <label>Status</label>
                <span class="status-badge">{{ $rlp->status }}</span>
            </div>
            <div>
                <label>Prepared By</label>
                <strong>{{ $rlp->creator->name ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th class="num">No</th>
                <th>Description</th>
                <th class="qty">Qty</th>
                <th class="unit">UOM</th>
                <th class="money">Part Catalog (Ext)</th>
                <th>Selected Vendor</th>
                <th>Estimasi (Days)</th>
                <th class="money">Vendor Price (Ext)</th>
                <th class="money">Revenue</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rlp->items as $item)
                <tr>
                    <td class="num">{{ $loop->iteration }}</td>
                    <td class="wrap">{{ $item->description }}{{ $item->pn ? ' — PN: '.$item->pn : '' }}</td>
                    <td class="qty">{{ $item->qty }}</td>
                    <td class="unit">{{ $item->uom }}</td>
                    <td class="money">Rp {{ number_format($item->part_catalog_ext_price, 0, ',', '.') }}</td>
                    <td class="wrap">{{ $item->selectedVendor->vendor_name ?? '-' }}</td>
                    <td style="white-space: nowrap;">{{ $item->selectedVendor?->delivery_estimate ? $item->selectedVendor->delivery_estimate.' days' : '-' }}</td>
                    <td class="money">Rp {{ number_format($item->selectedVendor->ext_price ?? 0, 0, ',', '.') }}</td>
                    <td class="money" style="color: {{ $item->revenue_ext_price < 0 ? '#dc2626' : '#059669' }}; font-weight: 600;">
                        Rp {{ number_format($item->revenue_ext_price, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total</td>
                <td class="money">Rp {{ number_format($rlp->part_catalog_ext_price, 0, ',', '.') }}</td>
                <td colspan="2"></td>
                <td></td>
                <td class="money" style="color: {{ $rlp->revenue_ext_price < 0 ? '#dc2626' : '#059669' }}">
                    Rp {{ number_format($rlp->revenue_ext_price, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    @if($rlp->costs->isNotEmpty())
        <p class="section-title">WUR Cost Estimasi</p>
        <table class="items">
            <thead>
                <tr>
                    <th class="num">No</th>
                    <th>Job Description</th>
                    <th class="qty">Qty</th>
                    <th class="money">U/Price</th>
                    <th class="money">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rlp->costs as $cost)
                    <tr>
                        <td class="num">{{ $loop->iteration }}</td>
                        <td class="wrap">{{ $cost->job_description }}</td>
                        <td class="qty">{{ rtrim(rtrim(number_format($cost->quantity, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="money">Rp {{ number_format($cost->u_price, 0, ',', '.') }}</td>
                        <td class="money">Rp {{ number_format($cost->total, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">WUR Grand Total</td>
                    <td class="money">Rp {{ number_format($rlp->wur_grand_total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <div class="signatures">
        @foreach($rlp->approvals->sortBy('step') as $approval)
            <x-print-approval-box :approval="$approval" />
        @endforeach
    </div>
</x-print-layout>
