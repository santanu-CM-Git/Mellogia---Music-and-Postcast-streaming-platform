<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mellogia – Subscription Invoice</title>

  <style>
    * {
      box-sizing: border-box;
      font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
    }

    body {
      background: #0e0e11;
      margin: 0;
      padding: 40px;
      color: #111;
    }

    .invoice-wrapper {
      max-width: 820px;
      margin: auto;
      background: #ffffff;
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
    }

    .invoice-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-bottom: 24px;
      border-bottom: 1px solid #ececec;
    }

    .brand img {
      height: 34px;
      width: auto;
      display: block;
    }

    .invoice-title {
      text-align: right;
    }

    .invoice-title h2 {
      margin: 0;
      font-size: 22px;
      font-weight: 700;
    }

    .invoice-title span {
      font-size: 13px;
      color: #666;
    }

    .info-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      margin-top: 36px;
    }

    .info-box h4 {
      margin: 0 0 10px;
      font-size: 14px;
      color: #777;
      font-weight: 500;
    }

    .info-box p {
      margin: 4px 0;
      font-size: 15px;
      font-weight: 500;
      color: #111;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 40px;
    }

    thead {
      background: #f4f4f7;
    }

    th {
      padding: 16px;
      font-size: 13px;
      font-weight: 600;
      color: #555;
      text-align: left;
    }

    td {
      padding: 18px 16px;
      font-size: 14px;
      color: #222;
    }

    tbody tr {
      border-bottom: 1px solid #eee;
    }

    .summary {
      display: flex;
      justify-content: flex-end;
      margin-top: 36px;
    }

    .summary-box {
      width: 320px;
    }

    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 15px;
    }

    .summary-row.total {
      font-size: 18px;
      font-weight: 700;
      border-top: 1px solid #ddd;
      padding-top: 14px;
    }

    .status {
      margin-top: 14px;
      display: inline-block;
      padding: 6px 16px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 600;
    }

    .status.paid, .status.succeeded {
      background: #dcfce7;
      color: #15803d;
    }

    .status.pending {
      background: #fef3c7;
      color: #b45309;
    }

    .status.failed {
      background: #fee2e2;
      color: #b91c1c;
    }

    .invoice-footer {
      margin-top: 44px;
      padding-top: 22px;
      border-top: 1px dashed #ddd;
      font-size: 13px;
      color: #666;
      text-align: center;
      line-height: 1.6;
    }

    .invoice-actions {
      display: flex;
      justify-content: center;
      gap: 12px;
      margin-bottom: 24px;
      flex-wrap: wrap;
    }

    .invoice-actions .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: background 0.2s, color 0.2s;
    }

    .invoice-actions .btn-print {
      background: #0e0e11;
      color: #fff;
    }

    .invoice-actions .btn-print:hover {
      background: #333;
    }

    .invoice-actions .btn-download {
      background: #15803d;
      color: #fff;
    }

    .invoice-actions .btn-download:hover {
      background: #166534;
    }

    @media print {
      body { background: #fff; padding: 0; }
      .invoice-actions { display: none !important; }
    }
  </style>
</head>
<body>

  <div class="invoice-actions no-print">
    <button type="button" class="btn btn-print" onclick="window.print();" aria-label="Print invoice">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
      Print
    </button>
    <button type="button" class="btn btn-download" onclick="window.print();" aria-label="Download as PDF">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
      Download PDF
    </button>
  </div>

  <div class="invoice-wrapper">

    <div class="invoice-header">
      <div class="brand">
        <img src="{{ asset('frontend/assets/images/mellogia-logo.png') }}" alt="Mellogia Logo" onerror="this.style.display='none'; this.nextElementSibling?.style.display='inline';" />
        {{-- <span style="font-size: 24px; font-weight: 700; color: #111;">Mellogia</span> --}}
      </div>
      <div class="invoice-title">
        <h2>Invoice</h2>
        <span>Invoice #{{ $invoiceNumber }}</span>
      </div>
    </div>

    <div class="info-grid">
      <div class="info-box">
        <h4>Billed To</h4>
        <p>{{ $user->name ?? $user->email ?? '—' }}</p>
        <p>{{ $user->email ?? '—' }}</p>
      </div>
      <div class="info-box">
        <h4>Invoice Details</h4>
        <p>Invoice Date: {{ $invoiceDate ? $invoiceDate->format('d M Y') : '—' }}</p>
        <p>Billing Period: @if($billingPeriodStart && $billingPeriodEnd){{ $billingPeriodStart->format('M d') }} – {{ $billingPeriodEnd->format('M d, Y') }}@else{{ $invoiceDate ? $invoiceDate->format('d M Y') : '—' }}@endif</p>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>Description</th>
          <th>Plan</th>
          <th>Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $payment->description ?? 'Subscription' }}</td>
          <td>{{ $planName }}</td>
          <td>{{ $currency === 'USD' ? '$' : $currency . ' ' }}{{ number_format($amount, 2) }}</td>
        </tr>
      </tbody>
    </table>

    <div class="summary">
      <div class="summary-box">
        <div class="summary-row">
          <span>Subtotal</span>
          <span>{{ $currency === 'USD' ? '$' : '' }}{{ number_format($amount, 2) }}{{ $currency !== 'USD' ? ' ' . $currency : '' }}</span>
        </div>
        <div class="summary-row">
          <span>Tax</span>
          <span>{{ $currency === 'USD' ? '$' : '' }}0.00</span>
        </div>
        <div class="summary-row total">
          <span>Total</span>
          <span>{{ $currency === 'USD' ? '$' : '' }}{{ number_format($amount, 2) }}{{ $currency !== 'USD' ? ' ' . $currency : '' }}</span>
        </div>
        <span class="status {{ $status }}">{{ ucfirst(strtolower($status ?? 'Pending')) }}</span>
      </div>
    </div>

    <div class="invoice-footer">
      This invoice was generated by Mellogia.<br />
      For support, contact <strong>support@mellogia.com</strong>
    </div>

  </div>

</body>
</html>
