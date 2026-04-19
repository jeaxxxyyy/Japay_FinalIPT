@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-label">Total Revenue</div>
    <div class="stat-value">₱184K</div>
    <div class="stat-change">↑ 12% this month</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Total Products</div>
    <div class="stat-value">8</div>
    <div class="stat-change">↑ 3 new added</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Orders</div>
    <div class="stat-value">5</div>
    <div class="stat-change">↑ 8% up this week</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Active Users</div>
    <div class="stat-value">4</div>
    <div class="stat-change">↑ 2 new</div>
  </div>
</div>

<div class="grid2">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Recent Orders</div>
      <a href="{{ route('orders.index') }}" style="color:var(--rose);text-decoration:none;font-size:12px;">View All →</a>
    </div>
    <table class="tbl">
      <thead>
        <tr>
          <th>Order</th>
          <th>Customer</th>
          <th>Amount</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>#ORD-001</strong></td>
          <td>Ana Reyes</td>
          <td>₱2,450</td>
          <td><span class="badge b-pending">Pending</span></td>
        </tr>
        <tr>
          <td><strong>#ORD-002</strong></td>
          <td>Maria Santos</td>
          <td>₱1,890</td>
          <td><span class="badge b-completed">Completed</span></td>
        </tr>
        <tr>
          <td><strong>#ORD-003</strong></td>
          <td>Jasmine Cruz</td>
          <td>₱3,120</td>
          <td><span class="badge b-pending">Pending</span></td>
        </tr>
        <tr>
          <td><strong>#ORD-004</strong></td>
          <td>Lisa Tan</td>
          <td>₱1,560</td>
          <td><span class="badge b-completed">Completed</span></td>
        </tr>
        <tr>
          <td><strong>#ORD-005</strong></td>
          <td>Emma White</td>
          <td>₱2,780</td>
          <td><span class="badge b-pending">Pending</span></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title">Low Stock Alert</div>
      <a href="{{ route('products.index') }}" style="color:var(--rose);text-decoration:none;font-size:12px;">View All →</a>
    </div>
    <table class="tbl">
      <thead>
        <tr>
          <th>Product</th>
          <th>Category</th>
          <th>Stock</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><strong>Velvet Matte Lip</strong></td>
          <td><span class="badge" style="background:var(--rose-light);color:var(--rose-dark);">Lips</span></td>
          <td>2 units</td>
        </tr>
        <tr>
          <td><strong>HD Foundation</strong></td>
          <td><span class="badge" style="background:var(--gold-light);color:#7d6010;">Face</span></td>
          <td>1 unit</td>
        </tr>
        <tr>
          <td><strong>Mascara Volume</strong></td>
          <td><span class="badge" style="background:#f0f0f0;color:#666;">Eyes</span></td>
          <td>3 units</td>
        </tr>
        <tr>
          <td><strong>Rose Blush Set</strong></td>
          <td><span class="badge" style="background:#ffe4e1;color:#c0392b;">Cheeks</span></td>
          <td>0 units</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
