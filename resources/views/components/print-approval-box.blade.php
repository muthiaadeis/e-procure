@props(['approval'])
@php
    $signerName = $approval->user?->name ?? $approval->signer?->name ?? null;
    $signerJabatan = $approval->user?->jabatan ?? $approval->signer?->jabatan ?? null;
@endphp
<div class="box">
    <p class="role">{{ $approval->label ?? ($approval->stage_label ?? 'Approval') }}</p>
    <div class="sig-space">
        @if($approval->isSigned() && !empty($approval->signature))
            <img src="{{ $approval->signature }}" alt="signature">
        @endif
    </div>
    <p class="name">{!! $signerName ? e($signerName) : '&nbsp;' !!}</p>
    @if(!empty($signerJabatan))
        <p class="jabatan">{{ $signerJabatan }}</p>
    @endif
    <p class="date">{{ $approval->signed_at ? $approval->signed_at->format('d-m-Y H:i') : 'Pending' }}</p>
</div>
