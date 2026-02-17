@extends('frontend.layouts.app')

@section('title', 'Mellogia | My Transactions')

@push('styles')
<style>
    .transactions__stats__wrap {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }
    .transactions__stat__card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .transactions__stat__card p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 13px;
    }
    .transactions__stat__card h3 {
        font-size: 26px;
        font-weight: 700;
        margin-top: 8px;
        color: #fff;
    }
    .transactions__stat__card h3.text__green {
        color: #10B981;
    }
    .transactions__stat__card h3.text__purple {
        color: #8B5CF6;
    }
    .transactions__stat__card .sub__text {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.4);
        margin-top: 4px;
    }
    .section__card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 24px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .section__card h3 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 16px;
        color: #fff;
    }
    .transactions__table {
        width: 100%;
        border-collapse: collapse;
    }
    .transactions__table th {
        text-align: left;
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(255, 255, 255, 0.5);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .transactions__table td {
        padding: 14px 16px;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.85);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .transactions__table tr:hover td {
        background: rgba(255, 255, 255, 0.03);
    }
    .txn__type__badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .txn__type__badge.subscription {
        background: rgba(139, 92, 246, 0.15);
        color: #A78BFA;
    }
    .txn__type__badge.podcast {
        background: rgba(236, 72, 153, 0.15);
        color: #F472B6;
    }
    .txn__status__badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
    .txn__status__badge.succeeded {
        background: rgba(16, 185, 129, 0.15);
        color: #34D399;
    }
    .amount__text {
        font-weight: 600;
        color: #fff;
    }
    .empty__state {
        text-align: center;
        padding: 48px 20px;
        color: rgba(255, 255, 255, 0.4);
    }
    .empty__state svg {
        margin-bottom: 12px;
        opacity: 0.4;
    }
    .empty__state p {
        font-size: 14px;
    }
    .pagination__wrap {
        display: flex;
        justify-content: center;
        margin-top: 16px;
    }
    .pagination__wrap .pagination {
        display: flex;
        gap: 4px;
        list-style: none;
        padding: 0;
    }
    .pagination__wrap .pagination li a,
    .pagination__wrap .pagination li span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 8px;
        border-radius: 8px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.7);
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        text-decoration: none;
        transition: all 0.2s;
    }
    .pagination__wrap .pagination li.active span {
        background: #8B5CF6;
        color: #fff;
        border-color: #8B5CF6;
    }
    .pagination__wrap .pagination li a:hover {
        background: rgba(255, 255, 255, 0.1);
    }
    .pagination__wrap .pagination li.disabled span {
        opacity: 0.3;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="body__content">
    <div class="heading__section mr__top__24">
        <div class="heading__wrap">
            <h2>My Transactions</h2>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="transactions__stats__wrap mr__top__24">
        <div class="transactions__stat__card">
            <p>Total Spent</p>
            <h3 class="text__green">${{ number_format($totalSpent, 2) }}</h3>
            <p class="sub__text">{{ $totalTransactions }} transaction{{ $totalTransactions !== 1 ? 's' : '' }}</p>
        </div>
        <div class="transactions__stat__card">
            <p>Subscriptions</p>
            <h3 class="text__purple">${{ number_format($subscriptionSpent, 2) }}</h3>
            <p class="sub__text">Plan payments</p>
        </div>
        <div class="transactions__stat__card">
            <p>Podcast Purchases</p>
            <h3>${{ number_format($podcastSpent, 2) }}</h3>
            <p class="sub__text">Paid podcasts</p>
        </div>
    </div>

    {{-- Transactions Table --}}
    <div class="section__card mr__top__24">
        <h3>Transaction History</h3>
        @if($payments->count() > 0)
            <div style="overflow-x: auto;">
                <table class="transactions__table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $index => $payment)
                            <tr>
                                <td>{{ $payments->firstItem() + $index }}</td>
                                <td>
                                    @if($payment->subscription_id)
                                        <span class="txn__type__badge subscription">
                                            <svg width="14" height="14" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M16.2067 10.1712L16.3786 8.34472C16.5136 6.91027 16.5811 6.19304 16.3357 5.89655C16.203 5.73617 16.0225 5.6379 15.8295 5.62095C15.4727 5.58961 15.0247 6.09967 14.1286 7.1198C13.6651 7.64737 13.4335 7.91115 13.1749 7.95203C13.0318 7.9746 12.8858 7.95135 12.7535 7.88482C12.5149 7.76467 12.3557 7.43859 12.0374 6.78638L10.3598 3.34864C9.7584 2.11621 9.45765 1.5 9 1.5C8.54235 1.5 8.2416 2.11621 7.64017 3.34864L5.96255 6.78639C5.64427 7.43859 5.48513 7.76467 5.24644 7.88482C5.11419 7.95135 4.96825 7.9746 4.82503 7.95203C4.56654 7.91115 4.33483 7.64737 3.8714 7.1198C2.97531 6.09967 2.52726 5.58961 2.17049 5.62095C1.97749 5.6379 1.79698 5.73617 1.66424 5.89655C1.41885 6.19304 1.48635 6.91027 1.62136 8.34472L1.79325 10.1712C2.07649 13.1806 2.21811 14.6854 3.10507 15.5926C3.99203 16.5 5.32138 16.5 7.98007 16.5H10.0199C12.6786 16.5 14.008 16.5 14.8949 15.5926C15.7819 14.6854 15.9235 13.1806 16.2067 10.1712Z" stroke="currentColor" stroke-width="1.2"/>
                                            </svg>
                                            Subscription
                                        </span>
                                    @elseif($payment->podcast_id)
                                        <span class="txn__type__badge podcast">
                                            <svg width="14" height="14" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M4.5 6C4.5 3.515 6.515 1.5 9 1.5s4.5 2.015 4.5 4.5v3.75c0 2.485-2.015 4.5-4.5 4.5S4.5 12.235 4.5 9.75V6Z" stroke="currentColor" stroke-width="1.2"/>
                                                <path d="M15.75 8.25v1.5c0 3.728-3.022 6.75-6.75 6.75S2.25 13.478 2.25 9.75v-1.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                                            </svg>
                                            Podcast
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($payment->subscription_id && $payment->subscription)
                                        {{ $payment->subscription->name }} Plan
                                    @elseif($payment->podcast_id && $payment->podcast)
                                        {{ $payment->podcast->title }}
                                    @else
                                        {{ $payment->description ?? 'Payment' }}
                                    @endif
                                </td>
                                <td><span class="amount__text">${{ number_format($payment->amount, 2) }}</span></td>
                                <td><span class="txn__status__badge succeeded">Succeeded</span></td>
                                <td>{{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : $payment->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
                <div class="pagination__wrap">
                    {{ $payments->links() }}
                </div>
            @endif
        @else
            <div class="empty__state">
                <svg width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 4C12.954 4 4 12.954 4 24s8.954 20 20 20 20-8.954 20-20S35.046 4 24 4Zm0 36c-8.837 0-16-7.163-16-16S15.163 8 24 8s16 7.163 16 16-7.163 16-16 16Z" fill="white"/><path d="M22 16h4v12h-4V16Zm0 16h4v4h-4v-4Z" fill="white"/></svg>
                <p>No transactions yet. Your purchases will appear here.</p>
            </div>
        @endif
    </div>
</div>
@endsection
