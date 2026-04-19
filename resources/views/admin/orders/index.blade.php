@extends('layouts.admin')

@section('title', 'Orders')

@section('actions')
<button class="btn btn-primary" onclick="openModal('addOrderModal')">+ New Order</button>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">All Orders</div>
    <input type="text" class="tbl-search" placeholder="Search orders..." onkeyup="filterTbl(this, 'orderTbl')">
  </div>
  <table class="tbl">
    <thead>
      <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="orderTbl">
      @foreach($orders as $index => $order)
      <tr>
        <td><strong>{{ $order['id'] }}</strong></td>
        <td>{{ $order['customer'] }}</td>
        <td>{{ $order['product'] }}</td>
        <td>{{ $order['qty'] }}</td>
        <td>₱{{ number_format($order['amount']) }}</td>
        <td>{{ $order['date'] }}</td>
        <td>
          @if($order['status'] === 'Completed')
            <span class="badge b-completed">Completed</span>
          @else
            <span class="badge b-pending">Pending</span>
          @endif
        </td>
        <td>
          <button class="act" onclick="editOrder({{ $index }})">✏ Edit</button>
          <button class="act danger" onclick="if(confirm('Delete this order?')) deleteOrder({{ $index }})">🗑 Delete</button>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

@section('modals')
<!-- ADD ORDER MODAL -->
<div class="overlay" id="addOrderModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title">Add Order</div>
      <button class="modal-x" onclick="closeModal('addOrderModal')">×</button>
    </div>
    <form method="POST" action="{{ route('orders.store') }}" onsubmit="return validateOrderForm()">
      @csrf
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Customer Name *</label>
          <input type="text" id="oCust" name="customer" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">Product *</label>
          <select id="oProd" name="product" class="form-select" required>
            <option value="">Choose product...</option>
            <option value="Velvet Matte Lipstick" data-price="349">Velvet Matte Lipstick (₱349)</option>
            <option value="HD Foundation SPF30" data-price="899">HD Foundation SPF30 (₱899)</option>
            <option value="Volume Mascara" data-price="449">Volume Mascara (₱449)</option>
            <option value="Rose Glow Blush" data-price="299">Rose Glow Blush (₱299)</option>
            <option value="Smokey Eye Palette" data-price="799">Smokey Eye Palette (₱799)</option>
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Quantity *</label>
            <input type="number" id="oQty" name="qty" class="form-input" value="1" min="1" required>
          </div>
          <div class="form-group">
            <label class="form-label">Price (₱) *</label>
            <input type="number" id="oPrice" name="price" class="form-input" readonly>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Status *</label>
          <select id="oStatus" name="status" class="form-select" required>
            <option value="Pending">Pending</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-outline" onclick="closeModal('addOrderModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Order</button>
      </div>
    </form>
  </div>
</div>
@endsection

<script>
function validateOrderForm() {
  const cust = document.getElementById('oCust').value.trim();
  const prod = document.getElementById('oProd').value;
  const qty = parseInt(document.getElementById('oQty').value);
  
  if (!cust || !prod || !qty) {
    toast('Please fill all required fields', 'error');
    return false;
  }
  return true;
}

function editOrder(index) {
  toast('Edit functionality coming soon!', 'warning');
}

function deleteOrder(index) {
  toast('Order deleted', 'error');
  location.reload();
}

// Update price when product is selected
document.addEventListener('DOMContentLoaded', () => {
  const prodSel = document.getElementById('oProd');
  if (prodSel) {
    prodSel.addEventListener('change', (e) => {
      const option = e.target.selectedOptions[0];
      const price = option.dataset.price || 0;
      document.getElementById('oPrice').value = price;
    });
  }
});
</script>
