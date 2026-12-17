<x-print-layout
    :title="$materialRequest->no_mr . ' — Material Request'"
    subtitle="Material Request Management"
    docType="Material Request"
    :docNumber="$materialRequest->no_mr"
    footerModule="Material Request Management"
>
    <div class="meta-card">
        <div class="meta-row-top">
            <div class="meta-field">
                <label>No MR</label>
                <strong>{{ $materialRequest->no_mr }}</strong>
            </div>
            <div class="meta-field">
                <label>Date</label>
                <strong>{{ $materialRequest->date?->format('d-m-Y') ?? '-' }}</strong>
            </div>
            <div class="meta-field">
                <label>Status</label>
                <span class="status-badge">{{ $materialRequest->status }}</span>
            </div>
        </div>
        <div class="meta-row-bottom">
            <div class="meta-field">
                <label>Charge To</label>
                <strong>{{ $materialRequest->charge_to ?: '-' }}</strong>
            </div>
            <div class="meta-field">
                <label>Requested By</label>
                <strong>{{ $materialRequest->creator->name ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th class="num">No</th>
                <th>Material Description</th>
                <th class="qty">Qty</th>
                <th class="unit">Unit</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materialRequest->items as $item)
                <tr>
                    <td class="num">{{ $loop->iteration }}</td>
                    <td class="wrap">{{ $item->description }}</td>
                    <td class="qty">{{ $item->quantity }}</td>
                    <td class="unit">{{ $item->unit }}</td>
                    <td class="wrap">{{ $item->remarks ?: '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signatures">
        @if($materialRequest->approvals && $materialRequest->approvals->isNotEmpty())
            @foreach($materialRequest->approvals as $approval)
                <x-print-approval-box :approval="$approval" />
            @endforeach
        @else
            <div class="box">
                <p class="role">Requested By</p>
                <div class="sig-space">
                    @if($materialRequest->created_signature)
                        <img src="{{ $materialRequest->created_signature }}" alt="signature">
                    @endif
                </div>
                <p class="name">{{ $materialRequest->creator->name ?? '-' }}</p>
                @if(!empty($materialRequest->creator?->jabatan))
                    <p class="jabatan">{{ $materialRequest->creator->jabatan }}</p>
                @endif
                <p class="date">{{ $materialRequest->created_at ? $materialRequest->created_at->format('d-m-Y H:i') : '-' }}</p>
            </div>
            <div class="box">
                <p class="role">Approval 1</p>
                <div class="sig-space">
                    @if($materialRequest->approved_a_signature)
                        <img src="{{ $materialRequest->approved_a_signature }}" alt="signature">
                    @endif
                </div>
                <p class="name">{{ $materialRequest->approverA->name ?? '-' }}</p>
                @if(!empty($materialRequest->approverA?->jabatan))
                    <p class="jabatan">{{ $materialRequest->approverA->jabatan }}</p>
                @endif
                <p class="date">{{ $materialRequest->approved_a_at?->format('d-m-Y H:i') ?? '-' }}</p>
            </div>
            <div class="box">
                <p class="role">Approval 2</p>
                <div class="sig-space">
                    @if($materialRequest->approved_c_signature)
                        <img src="{{ $materialRequest->approved_c_signature }}" alt="signature">
                    @endif
                </div>
                <p class="name">{{ $materialRequest->approverC->name ?? '-' }}</p>
                @if(!empty($materialRequest->approverC?->jabatan))
                    <p class="jabatan">{{ $materialRequest->approverC->jabatan }}</p>
                @endif
                <p class="date">{{ $materialRequest->approved_c_at?->format('d-m-Y H:i') ?? '-' }}</p>
            </div>
            <div class="box">
                <p class="role">Finance</p>
                <div class="sig-space">
                    @if($materialRequest->paid_signature)
                        <img src="{{ $materialRequest->paid_signature }}" alt="signature">
                    @endif
                </div>
                @if($materialRequest->is_rejected_by_finance)
                    <p class="name">{{ $materialRequest->financeRejector->name ?? '-' }}</p>
                    @if(!empty($materialRequest->financeRejector?->jabatan))
                        <p class="jabatan">{{ $materialRequest->financeRejector->jabatan }}</p>
                    @endif
                    <p class="date">Rejected · {{ $materialRequest->finance_rejected_at?->format('d-m-Y H:i') ?? '-' }}</p>
                @elseif($materialRequest->paid_at)
                    <p class="name">{{ $materialRequest->paidByUser->name ?? '-' }}</p>
                    @if(!empty($materialRequest->paidByUser?->jabatan))
                        <p class="jabatan">{{ $materialRequest->paidByUser->jabatan }}</p>
                    @endif
                    <p class="date">{{ $materialRequest->paid_at->format('d-m-Y H:i') }}</p>
                @else
                    <p class="name">&nbsp;</p>
                    <p class="date">Pending</p>
                @endif
            </div>
        @endif
    </div>
</x-print-layout>
