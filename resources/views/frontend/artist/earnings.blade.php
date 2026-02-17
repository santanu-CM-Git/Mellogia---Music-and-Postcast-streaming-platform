@extends('frontend.layouts.artist')

@section('title', 'Mellogia | My Earnings')

@push('styles')
<style>
    .earnings__stats__wrap {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }
    .earnings__stat__card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 20px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .earnings__stat__card p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 13px;
    }
    .earnings__stat__card h3 {
        font-size: 28px;
        font-weight: 700;
        margin-top: 8px;
        color: #fff;
    }
    .earnings__stat__card h3.text__green {
        color: #10B981;
    }
    .earnings__stat__card .sub__text {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.4);
        margin-top: 4px;
    }
    .chart__wrap {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 24px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .chart__wrap h3 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 16px;
        color: #fff;
    }
    .chart__wrap canvas {
        width: 100% !important;
        max-height: 300px;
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
    .transactions__table .buyer__info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .transactions__table .buyer__avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: rgba(139, 92, 246, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: #8B5CF6;
        flex-shrink: 0;
    }
    .amount__badge {
        color: #10B981;
        font-weight: 600;
    }
    .top__podcasts__wrap {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 24px;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .top__podcasts__wrap h3 {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 16px;
        color: #fff;
    }
    .top__podcast__item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    .top__podcast__item:last-child {
        border-bottom: none;
    }
    .top__podcast__info {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .top__podcast__rank {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(139, 92, 246, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        color: #8B5CF6;
    }
    .top__podcast__img {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
    }
    .top__podcast__details h4 {
        font-size: 14px;
        font-weight: 600;
        color: #fff;
    }
    .top__podcast__details p {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 2px;
    }
    .top__podcast__revenue {
        text-align: right;
    }
    .top__podcast__revenue h4 {
        font-size: 14px;
        font-weight: 700;
        color: #10B981;
    }
    .top__podcast__revenue p {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 2px;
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
    .subscription__card {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.15), rgba(236, 72, 153, 0.1));
        border-radius: 12px;
        padding: 24px;
        border: 1px solid rgba(139, 92, 246, 0.25);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
    }
    .subscription__info {
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .subscription__icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(139, 92, 246, 0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .subscription__details h4 {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
    }
    .subscription__details p {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 4px;
    }
    .subscription__details .plan__price {
        color: #A78BFA;
        font-weight: 600;
    }
    .subscription__badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: rgba(16, 185, 129, 0.15);
        color: #34D399;
    }
    .subscription__actions .btn__upgrade {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background: #8B5CF6;
        color: #fff;
        text-decoration: none;
        transition: background 0.2s;
    }
    .subscription__actions .btn__upgrade:hover {
        background: #7C3AED;
    }
    .grid__two__col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }
    @media (max-width: 991px) {
        .grid__two__col {
            grid-template-columns: 1fr;
        }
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
    {{-- Profile Header --}}
    <div class="content__two">
        <div class="slider__card">
            @if($artist->cover_photo)
                <img src="{{ $artist->cover_photo }}" alt="{{ $artist->artist_name }}">
            @elseif($artist->image)
                <img src="{{ $artist->image }}" alt="{{ $artist->artist_name }}">
            @else
                <img src="{{ asset('frontend/assets/images/Rectangle-2.webp') }}" alt="{{ $artist->artist_name }}">
            @endif
        </div>
        <div class="profile__detail">
            <div class="content__detail">
                <h2 class="f__h1">{{ $artist->artist_name }}</h2>
                <p class="mr__top__08">{{ $artist->city ?? '' }}{{ $artist->city && $artist->country ? ', ' : '' }}{{ $artist->country ?? '' }}</p>
            </div>
            <div class="profile__links mr__top__56">
                <div class="links__wrap stats__wrapper">
                    <div class="item__card__wrap">
                        <a href="#">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/user-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ $stats['total_followers'] ?? 0 }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Followers</p>
                        </a>
                    </div>
                    <div class="item__card__wrap">
                        <a href="{{ route('artist-dashboard.songs') }}">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/song-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ $stats['songs_count'] ?? 0 }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Songs</p>
                        </a>
                    </div>
                    <div class="item__card__wrap">
                        <a href="{{ route('artist-dashboard.albums') }}">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/album-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ $stats['albums_count'] ?? 0 }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Albums</p>
                        </a>
                    </div>
                    <div class="item__card__wrap">
                        <a href="{{ route('artist-dashboard.podcasts') }}">
                            <div class="card__header">
                                <i class="icon__box">
                                    <img src="{{ asset('frontend/assets/images/podcast-pink.svg') }}" alt="" />
                                </i>
                                <h3 class="f__h3">{{ $artist->podcasts_count ?? 0 }}</h3>
                            </div>
                            <p class="mr__top__10 f__capitalize">Podcasts</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Earnings Stats Cards --}}
    <div class="earnings__stats__wrap mr__top__56">
        <div class="earnings__stat__card">
            <p>Total Earnings</p>
            <h3 class="text__green">${{ number_format($totalEarnings, 2) }}</h3>
            <p class="sub__text">All time revenue</p>
        </div>
        <div class="earnings__stat__card">
            <p>This Month</p>
            <h3 class="text__green">${{ number_format($earningsThisMonth, 2) }}</h3>
            <p class="sub__text">{{ $salesThisMonth }} sale{{ $salesThisMonth !== 1 ? 's' : '' }} this month</p>
        </div>
        <div class="earnings__stat__card">
            <p>Last Month</p>
            <h3>${{ number_format($earningsLastMonth, 2) }}</h3>
            <p class="sub__text">Previous month revenue</p>
        </div>
        <div class="earnings__stat__card">
            <p>Total Sales</p>
            <h3>{{ number_format($totalSales) }}</h3>
            <p class="sub__text">Podcast purchases</p>
        </div>
    </div>

    {{-- Current Subscription --}}
    <div class="subscription__card mr__top__24">
        <div class="subscription__info">
            <div class="subscription__icon">
                <svg width="24" height="24" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16.2067 10.1712L16.3786 8.34472C16.5136 6.91027 16.5811 6.19304 16.3357 5.89655C16.203 5.73617 16.0225 5.6379 15.8295 5.62095C15.4727 5.58961 15.0247 6.09967 14.1286 7.1198C13.6651 7.64737 13.4335 7.91115 13.1749 7.95203C13.0318 7.9746 12.8858 7.95135 12.7535 7.88482C12.5149 7.76467 12.3557 7.43859 12.0374 6.78638L10.3598 3.34864C9.7584 2.11621 9.45765 1.5 9 1.5C8.54235 1.5 8.2416 2.11621 7.64017 3.34864L5.96255 6.78639C5.64427 7.43859 5.48513 7.76467 5.24644 7.88482C5.11419 7.95135 4.96825 7.9746 4.82503 7.95203C4.56654 7.91115 4.33483 7.64737 3.8714 7.1198C2.97531 6.09967 2.52726 5.58961 2.17049 5.62095C1.97749 5.6379 1.79698 5.73617 1.66424 5.89655C1.41885 6.19304 1.48635 6.91027 1.62136 8.34472L1.79325 10.1712C2.07649 13.1806 2.21811 14.6854 3.10507 15.5926C3.99203 16.5 5.32138 16.5 7.98007 16.5H10.0199C12.6786 16.5 14.008 16.5 14.8949 15.5926C15.7819 14.6854 15.9235 13.1806 16.2067 10.1712Z" stroke="#A78BFA" stroke-width="1.5"/>
                </svg>
            </div>
            <div class="subscription__details">
                @if($subscription)
                    <h4>{{ $subscription->name }} Plan</h4>
                    <p><span class="plan__price">${{ number_format($subscription->price, 2) }}/month</span> &middot; {{ $subscription->listen_limit_label }} listens</p>
                @else
                    <h4>No Active Plan</h4>
                    <p>Subscribe to a plan to unlock more features</p>
                @endif
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 12px;">
            @if($subscription)
                <span class="subscription__badge">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><circle cx="6" cy="6" r="4" fill="#34D399"/></svg>
                    Active
                </span>
            @endif
            <div class="subscription__actions">
                <a href="{{ route('subscriptions.index') }}" class="btn__upgrade">
                    @if($subscription && (float)$subscription->price > 0)
                        Manage Plan
                    @else
                        Upgrade Plan
                    @endif
                </a>
            </div>
        </div>
    </div>

    {{-- Charts + Top Selling --}}
    <div class="grid__two__col mr__top__24">
        {{-- Revenue Chart --}}
        <div class="chart__wrap">
            <h3>Revenue (Last 12 Months)</h3>
            <canvas id="earningsChart"></canvas>
        </div>

        {{-- Top Selling Podcasts --}}
        <div class="top__podcasts__wrap">
            <h3>Top Selling Podcasts</h3>
            @if($topPodcasts->count() > 0)
                @foreach($topPodcasts as $index => $item)
                    <div class="top__podcast__item">
                        <div class="top__podcast__info">
                            <div class="top__podcast__rank">{{ $index + 1 }}</div>
                            @if($item->podcast && $item->podcast->image)
                                <img class="top__podcast__img" src="{{ $item->podcast->image }}" alt="">
                            @else
                                <div class="top__podcast__img" style="background: rgba(139,92,246,0.2); display:flex; align-items:center; justify-content:center;">
                                    <svg width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 6C4.5 3.515 6.515 1.5 9 1.5s4.5 2.015 4.5 4.5v3.75c0 2.485-2.015 4.5-4.5 4.5S4.5 12.235 4.5 9.75V6Z" stroke="#8B5CF6" stroke-width="1.5"/></svg>
                                </div>
                            @endif
                            <div class="top__podcast__details">
                                <h4>{{ $item->podcast->title ?? 'Deleted Podcast' }}</h4>
                                <p>{{ $item->sales_count }} sale{{ $item->sales_count > 1 ? 's' : '' }}</p>
                            </div>
                        </div>
                        <div class="top__podcast__revenue">
                            <h4>${{ number_format($item->total_revenue, 2) }}</h4>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="empty__state">
                    <svg width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 4C12.954 4 4 12.954 4 24s8.954 20 20 20 20-8.954 20-20S35.046 4 24 4Zm0 36c-8.837 0-16-7.163-16-16S15.163 8 24 8s16 7.163 16 16-7.163 16-16 16Z" fill="white"/><path d="M22 16h4v12h-4V16Zm0 16h4v4h-4v-4Z" fill="white"/></svg>
                    <p>No podcast sales yet</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Transactions --}}
    <div class="section__card mr__top__24">
        <h3>Recent Transactions</h3>
        @if($transactions->count() > 0)
            <div style="overflow-x: auto;">
                <table class="transactions__table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Podcast</th>
                            <th>Buyer</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $index => $transaction)
                            <tr>
                                <td>{{ $transactions->firstItem() + $index }}</td>
                                <td>{{ $transaction->podcast->title ?? 'Deleted Podcast' }}</td>
                                <td>
                                    <div class="buyer__info">
                                        <div class="buyer__avatar">
                                            {{ strtoupper(substr($transaction->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <span>{{ $transaction->user->name ?? 'Unknown User' }}</span>
                                    </div>
                                </td>
                                <td><span class="amount__badge">${{ number_format($transaction->amount_paid, 2) }}</span></td>
                                <td>{{ $transaction->purchased_at ? $transaction->purchased_at->format('M d, Y h:i A') : 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
                <div class="pagination__wrap">
                    {{ $transactions->links() }}
                </div>
            @endif
        @else
            <div class="empty__state">
                <svg width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M24 4C12.954 4 4 12.954 4 24s8.954 20 20 20 20-8.954 20-20S35.046 4 24 4Zm0 36c-8.837 0-16-7.163-16-16S15.163 8 24 8s16 7.163 16 16-7.163 16-16 16Z" fill="white"/><path d="M22 16h4v12h-4V16Zm0 16h4v4h-4v-4Z" fill="white"/></svg>
                <p>No transactions yet. Your podcast sales will appear here.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('earningsChart');
    if (!ctx) return;

    const chartData = @json($earningsChartData);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [
                {
                    label: 'Revenue ($)',
                    data: chartData.earnings,
                    backgroundColor: 'rgba(139, 92, 246, 0.6)',
                    borderColor: '#8B5CF6',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6,
                },
                {
                    label: 'Sales',
                    data: chartData.sales,
                    backgroundColor: 'rgba(16, 185, 129, 0.6)',
                    borderColor: '#10B981',
                    borderWidth: 1,
                    borderRadius: 6,
                    barPercentage: 0.6,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    labels: {
                        color: 'rgba(255,255,255,0.7)',
                        font: { size: 12 },
                        usePointStyle: true,
                        pointStyle: 'rectRounded',
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.85)',
                    titleColor: '#fff',
                    bodyColor: 'rgba(255,255,255,0.8)',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 12,
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.label === 'Revenue ($)') {
                                return 'Revenue: $' + context.parsed.y.toFixed(2);
                            }
                            return 'Sales: ' + context.parsed.y;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: { color: 'rgba(255,255,255,0.5)', font: { size: 11 } }
                },
                y: {
                    position: 'left',
                    grid: { color: 'rgba(255,255,255,0.05)' },
                    ticks: {
                        color: 'rgba(255,255,255,0.5)',
                        font: { size: 11 },
                        callback: function(value) { return '$' + value; }
                    },
                    beginAtZero: true,
                },
                y1: {
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        color: 'rgba(255,255,255,0.5)',
                        font: { size: 11 },
                        stepSize: 1,
                    },
                    beginAtZero: true,
                }
            }
        }
    });
});
</script>
@endpush
