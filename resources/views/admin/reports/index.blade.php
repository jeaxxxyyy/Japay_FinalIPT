@extends('layouts.admin')

@section('title', 'Reports')

@section('actions')
<button class="btn btn-gold" onclick="exportReport()">⬇ Export PDF</button>
@endsection

@section('content')
<!-- TOP METRICS -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Total Revenue</div>
    <div class="stat-value">₱85.7K</div>
    <div class="stat-change">↑ 12% this month</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Orders</div>
    <div class="stat-value">175</div>
    <div class="stat-change">↑ 8% this week</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Avg Order Value</div>
    <div class="stat-value">₱489</div>
    <div class="stat-change">↑ 3% from last month</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Conversion Rate</div>
    <div class="stat-value">3.2%</div>
    <div class="stat-change">↑ 0.5% improvement</div>
  </div>
</div>

<!-- SALES BY PRODUCT -->
<div class="card">
  <div class="card-header">
    <div class="card-title">Sales by Product</div>
  </div>
  <div class="card-body">
    @foreach($salesData as $item)
    <div class="bar-row">
      <div class="bar-lbl">{{ $item['product'] }}</div>
      <div class="bar-wrap">
        <div class="bar-fill" style="width: {{ ($item['sales'] / 55) * 100 }}%">
          <div class="bar-val">{{ $item['sales'] }} sales</div>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<!-- REVENUE BREAKDOWN -->
<div class="grid2" style="margin-top:20px;">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Revenue Breakdown</div>
    </div>
    <div class="card-body">
      <div style="font-size:13px;line-height:2;">
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
          <span>Cosmetics:</span>
          <strong>₱52,400</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
          <span>Skincare:</span>
          <strong>₱18,900</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
          <span>Tools:</span>
          <strong>₱11,200</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;font-weight:600;color:var(--rose-dark);">
          <span>Total:</span>
          <strong>₱82,500</strong>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title">Top Customers</div>
    </div>
    <div class="card-body">
      <div style="font-size:13px;line-height:2;">
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
          <span>Maria Santos</span>
          <strong>₱8,450</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
          <span>Ana Reyes</span>
          <strong>₱6,230</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);">
          <span>Jasmine Cruz</span>
          <strong>₱5,890</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;">
          <span>Lisa Tan</span>
          <strong>₱4,560</strong>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- DETAILED TABLE -->
<div class="card" style="margin-top:20px;">
  <div class="card-header">
    <div class="card-title">Product Performance</div>
  </div>
  <table class="tbl">
    <thead>
      <tr>
        <th>Product</th>
        <th>Sales Units</th>
        <th>Revenue</th>
        <th>Avg Price</th>
        <th>% of Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($salesData as $item)
      <tr>
        <td><strong>{{ $item['product'] }}</strong></td>
        <td>{{ $item['sales'] }}</td>
        <td>₱{{ number_format($item['revenue']) }}</td>
        <td>₱{{ number_format($item['revenue'] / $item['sales']) }}</td>
        <td>{{ round(($item['revenue'] / 85700) * 100, 1) }}%</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

<script>
function exportReport() {
  toast('Report exported as PDF! ⬇', 'success');
}
</script>
