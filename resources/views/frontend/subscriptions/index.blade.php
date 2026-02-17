@extends('frontend.layouts.app')

@section('title', 'Mellogia | Subscription')

@section('content')
<div class="body__content">
   <div class="content__one mr__top__30">
      <div class="heading__section justify__content__space">
         <div class="heading__wrap">
            <h2 class="f__h2__large f__capitalize">Subscriptions</h2>
            <p><span>Manage your plan and view your billing details</span></p>
         </div>
      </div>
      @php
         $plan = $currentPlan ?? null;
         $planName = $plan ? $plan->name : 'Free Plan';
         $planPrice = $plan ? $plan->price : 0;
         $isUnlimited = $songsLimit === null;
         $limit = $isUnlimited ? 0 : ($songsLimit > 0 ? $songsLimit : 5);
         $progress = (!$isUnlimited && $limit > 0) ? min(100, round(($listenedCount / $limit) * 100)) : 0;
      @endphp
      <div class="plan__usage__card mr__top__24">
         <div class="card__header">
            <i class="icon__box">
               <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.50244 14.9938V4.165L17.5058 2.49902V13.3278" stroke="#99A1AF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M5.00181 17.4928C6.38298 17.4928 7.50264 16.374 7.50264 14.9938C7.50264 13.6137 6.38298 12.4949 5.00181 12.4949C3.62064 12.4949 2.50098 13.6137 2.50098 14.9938C2.50098 16.374 3.62064 17.4928 5.00181 17.4928Z" stroke="#99A1AF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                  <path d="M15.0052 15.8268C16.3864 15.8268 17.5061 14.708 17.5061 13.3278C17.5061 11.9477 16.3864 10.8289 15.0052 10.8289C13.6241 10.8289 12.5044 11.9477 12.5044 13.3278C12.5044 14.708 13.6241 15.8268 15.0052 15.8268Z" stroke="#99A1AF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
               </svg>
            </i>
            <div class="plan__wrap">
               <h3 class="f__h2__large">{{ $planName }}</h3>
               <p><span>${{ number_format($planPrice, 0) }}/month</span></p>
            </div>
            @if($isExpired ?? false)
            <div class="plan__card" style="background: rgba(255,165,0,0.15); border: 1px solid rgba(255,165,0,0.3);"><span style="color: #FFA500;">Expired</span></div>
            @else
            <div class="plan__card"><span>Active</span></div>
            @endif
         </div>
         @if($isUnlimited)
         <div class="progress__bar__wrap mr__top__24">
            <div class="heading__section justify__content__space">
               <p>Songs this month</p>
               <p>Unlimited</p>
            </div>
         </div>
         @else
         <div class="progress__bar__wrap mr__top__24">
            <div class="heading__section justify__content__space">
               <p>Songs used this month</p>
               <p>{{ $listenedCount }} / {{ $limit }}</p>
            </div>
            <div class="progress progress__bar" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">
               <div class="progress-bar" style="width: {{ $progress }}%;"></div>
            </div>
         </div>
         @endif
      </div>
   </div>

   <div class="content__one mr__top__30">
      <div class="heading__wrap">
         <h2 class="f__h3 f__capitalize">Available Plans</h2>
      </div>
      <div class="plan__grid__wrap mr__top__24">
         @foreach($subscriptions as $sub)
         @php
            $isCurrent = $user->subscription_id === $sub->id;
            $subLimit = $sub->songs_limit ?? 0;
            $limitLabel = $subLimit > 0 ? $subLimit . ' song' . ($subLimit === 1 ? '' : 's') . ' per month' : 'Unlimited song listening';
            $iconGold = stripos($sub->name, 'gold') !== false;
            $iconPlatinum = stripos($sub->name, 'platinum') !== false;
         @endphp
         <div class="item__card">
            <div class="price__card__header">
               <i class="icon__box">
                  @if($iconGold)
                  <svg width="24" height="20" viewBox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <g clip-path="url(#clip0_1701_8608)">
                        <path d="M11.0199 2.34313C11.0628 2.15205 11.1846 1.97946 11.3641 1.85527C11.5437 1.73107 11.7698 1.66309 12.0032 1.66309C12.2366 1.66309 12.4627 1.73107 12.6423 1.85527C12.8219 1.97946 12.9436 2.15205 12.9865 2.34313L14.0378 6.97287C14.1125 7.30202 14.3045 7.60479 14.589 7.84165C14.8734 8.07851 15.237 8.23847 15.6322 8.30065L21.1918 9.17612C21.4212 9.21181 21.6285 9.31321 21.7776 9.46275C21.9268 9.61229 22.0084 9.80056 22.0084 9.99494C22.0084 10.1893 21.9268 10.3776 21.7776 10.5271C21.6285 10.6767 21.4212 10.7781 21.1918 10.8138L15.6322 11.6892C15.237 11.7514 14.8734 11.9114 14.589 12.1482C14.3045 12.3851 14.1125 12.6879 14.0378 13.017L12.9865 17.6468C12.9436 17.8378 12.8219 18.0104 12.6423 18.1346C12.4627 18.2588 12.2366 18.3268 12.0032 18.3268C11.7698 18.3268 11.5437 18.2588 11.3641 18.1346C11.1846 18.0104 11.0628 17.8378 11.0199 17.6468L9.96865 13.017C9.89399 12.6879 9.7019 12.3851 9.41747 12.1482C9.13304 11.9114 8.76947 11.7514 8.37421 11.6892L2.81467 10.8138C2.58521 10.7781 2.37796 10.6767 2.22882 10.5271C2.07969 10.3776 1.99805 10.1893 1.99805 9.99494C1.99805 9.80056 2.07969 9.61229 2.22882 9.46275C2.37796 9.31321 2.58521 9.21181 2.81467 9.17612L8.37421 8.30065C8.76947 8.23847 9.13304 8.07851 9.41747 7.84165C9.7019 7.60479 9.89399 7.30202 9.96865 6.97287L11.0199 2.34313Z" stroke="#F0B100" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M20.0049 1.66504V4.99698" stroke="#F0B100" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M22.006 3.33105H18.0049" stroke="#F0B100" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M4.00056 18.3241C5.10543 18.3241 6.00111 17.5783 6.00111 16.6582C6.00111 15.7381 5.10543 14.9922 4.00056 14.9922C2.89568 14.9922 2 15.7381 2 16.6582C2 17.5783 2.89568 18.3241 4.00056 18.3241Z" stroke="#F0B100" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                     </g>
                     <defs><clipPath id="clip0_1701_8608"><rect width="24.0067" height="19.9917" fill="white"/></clipPath></defs>
                  </svg>
                  @elseif($iconPlatinum)
                  <svg width="24" height="20" viewBox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M11.5651 2.7205C11.6083 2.6552 11.6717 2.60074 11.7487 2.56282C11.8258 2.52489 11.9137 2.50488 12.0032 2.50488C12.0927 2.50488 12.1806 2.52489 12.2577 2.56282C12.3347 2.60074 12.3981 2.6552 12.4413 2.7205L15.3941 7.38855C15.4646 7.49664 15.5628 7.59041 15.6819 7.66312C15.801 7.73583 15.938 7.78568 16.0829 7.80909C16.2279 7.8325 16.3773 7.8289 16.5204 7.79853C16.6635 7.76816 16.7967 7.71179 16.9106 7.63345L21.1887 4.58139C21.2709 4.52576 21.3721 4.49327 21.4778 4.48859C21.5835 4.48392 21.6883 4.50729 21.777 4.55535C21.8658 4.60342 21.9339 4.67369 21.9716 4.75606C22.0094 4.83842 22.0147 4.92864 21.987 5.01371L19.1522 13.5485C19.0943 13.7231 18.9697 13.8773 18.7971 13.9876C18.6245 14.098 18.4135 14.1585 18.1959 14.1599H5.81148C5.59376 14.1586 5.38247 14.0982 5.20971 13.9879C5.03694 13.8775 4.91213 13.7233 4.85422 13.5485L2.02043 5.01454C1.99267 4.92947 1.99804 4.83926 2.03577 4.75689C2.0735 4.67452 2.14165 4.60425 2.23039 4.55619C2.31913 4.50812 2.4239 4.48475 2.52961 4.48943C2.63532 4.49411 2.73652 4.5266 2.81865 4.58222L7.09584 7.63428C7.20967 7.71262 7.34291 7.76899 7.48601 7.79936C7.6291 7.82973 7.7785 7.83334 7.92347 7.80993C8.06844 7.78651 8.20538 7.73666 8.32447 7.66395C8.44356 7.59124 8.54184 7.49748 8.61226 7.38939L11.5651 2.7205Z" stroke="#C27AFF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                     <path d="M5.00098 17.4932H19.0049" stroke="#C27AFF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  @else
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M7.50244 14.9938V4.165L17.5058 2.49902V13.3278" stroke="#99A1AF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                     <path d="M5.00181 17.4928C6.38298 17.4928 7.50264 16.374 7.50264 14.9938C7.50264 13.6137 6.38298 12.4949 5.00181 12.4949C3.62064 12.4949 2.50098 13.6137 2.50098 14.9938C2.50098 16.374 3.62064 17.4928 5.00181 17.4928Z" stroke="#99A1AF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                     <path d="M15.0052 15.8268C16.3864 15.8268 17.5061 14.708 17.5061 13.3278C17.5061 11.9477 16.3864 10.8289 15.0052 10.8289C13.6241 10.8289 12.5044 11.9477 12.5044 13.3278C12.5044 14.708 13.6241 15.8268 15.0052 15.8268Z" stroke="#99A1AF" stroke-width="1.66597" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                  @endif
               </i>
               <div class="plan__wrap">
                  <h3 class="f__h3__medium">{{ $sub->name }}</h3>
                  <p><span>{{ $sub->description ?: '$' . number_format($sub->price, 0) . '/month' }}</span></p>
               </div>
            </div>
            <div class="price__tag f__h2__large mr__top__24">${{ number_format($sub->price, 0) }}<span>/month</span></div>
            <ul>
               <li>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3337 4L6.00033 11.3333L2.66699 8" stroke="#00C950" stroke-width="1.33278" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  {{ $limitLabel }}</li>
               @if($sub->features && is_array($sub->features))
               @foreach($sub->features as $feature)
               <li>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3337 4L6.00033 11.3333L2.66699 8" stroke="#00C950" stroke-width="1.33278" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  {{ $feature }}</li>
               @endforeach
               @else
               <li>
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M13.3337 4L6.00033 11.3333L2.66699 8" stroke="#00C950" stroke-width="1.33278" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  {{ $subLimit > 0 ? 'Basic audio quality' : 'Lossless audio quality' }}</li>
               @endif
            </ul>
            @if($isCurrent)
            <button class="btn__wrap mr__top__24" disabled type="button">Current Plan</button>
            @else
            <button class="btn__wrap mr__top__24 subscribe-btn" data-id="{{ $sub->id }}" type="button">{{ $sub->price > 0 ? 'Upgrade Plan' : 'Select Plan' }}</button>
            @endif
         </div>
         @endforeach
      </div>
   </div>

   <div class="content__one">
      <div class="heading__wrap">
         <h2 class="f__h3 f__capitalize">Billing History</h2>
      </div>
      <div class="billing__table mr__top__24">
         <div class="table-responsive">
            <table class="table">
               <thead>
                  <tr>
                     <th>Plan & Period</th>
                     <th>Amount</th>
                     <th>Billed On</th>
                     <th>Status</th>
                     <th>Invoice</th>
                  </tr>
               </thead>
               <tbody>
                  @forelse($payments as $payment)
                  @php
                     $sub = $payment->subscription;
                     $planName = $sub ? $sub->name : 'Subscription';
                     $periodStart = $payment->paid_at ? $payment->paid_at->format('M j, Y') : '—';
                     $periodEnd = $payment->paid_at && $sub ? $payment->paid_at->copy()->addDays((int) $sub->duration)->format('M j, Y') : '—';
                  @endphp
                  <tr>
                     <td>{{ $planName }}<span>Access period: {{ $periodStart }} – {{ $periodEnd }}</span></td>
                     <td>${{ number_format($payment->amount, 2) }}</td>
                     <td>{{ $payment->paid_at ? $payment->paid_at->format('M j, Y') : '—' }}</td>
                     <td><span>{{ ucfirst($payment->status ?? 'N/A') }}</span></td>
                     <td>
                        INV-{{ $payment->id }}
                        <span>
                           <a href="{{ route('invoice.show', $payment) }}">
                              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M8 10V2" stroke="#C27AFF" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M14 10V12.6667C14 13.0203 13.8595 13.3594 13.6095 13.6095C13.3594 13.8595 13.0203 14 12.6667 14H3.33333C2.97971 14 2.64057 13.8595 2.39052 13.6095C2.14048 13.3594 2 13.0203 2 12.6667V10" stroke="#C27AFF" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                                 <path d="M4.66699 6.66699L8.00033 10.0003L11.3337 6.66699" stroke="#C27AFF" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"/>
                              </svg>Download Invoice
                           </a>
                        </span>
                     </td>
                  </tr>
                  @empty
                  <tr>
                     <td colspan="5" class="text-center" style="padding: 20rem; color: #999;">No billing history yet.</td>
                  </tr>
                  @endforelse
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.subscribe-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const subId = this.dataset.id;
            const button = this;
            const originalText = button.textContent;

            button.disabled = true;
            button.textContent = 'Processing...';

            const token = localStorage.getItem('auth_token');
            if (!token) {
                window.location.href = '{{ route("login") }}';
                return;
            }

            fetch('/api/subscriptions/' + subId + '/subscribe', {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Subscription activated successfully!', 'success');
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    showToast(data.message || 'Failed to subscribe. Please try again.', 'error');
                    button.disabled = false;
                    button.textContent = originalText;
                }
            })
            .catch(error => {
                console.error('Subscribe error:', error);
                showToast('Something went wrong. Please try again.', 'error');
                button.disabled = false;
                button.textContent = originalText;
            });
        });
    });

    function showToast(message, type) {
        const el = document.createElement('div');
        el.style.cssText = 'position:fixed;top:20px;right:20px;z-index:99999;padding:14px 24px;border-radius:10px;font-size:14px;font-weight:600;color:#fff;max-width:360px;box-shadow:0 8px 24px rgba(0,0,0,0.3);transition:opacity 0.4s;opacity:1;';
        el.style.background = type === 'success' ? '#10B981' : '#EF4444';
        el.textContent = message;
        document.body.appendChild(el);
        setTimeout(() => { el.style.opacity = '0'; setTimeout(() => el.remove(), 400); }, 3000);
    }
});
</script>
@endpush
@endsection
