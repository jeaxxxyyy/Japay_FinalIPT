@extends('layouts.admin')

@section('title', 'Products')

@section('actions')
<button class="btn btn-primary" onclick="openModal('addProdModal')">+ Add Product</button>
@endsection

@section('content')
<div class="product-grid" id="productGrid">
  @foreach($products as $index => $product)
  <div class="prod-card">
    <div class="prod-img">💄</div>
    <div class="prod-info">
      <div class="prod-name">{{ $product['name'] }}</div>
      <div class="prod-cat">{{ $product['category'] }}</div>
      <div class="prod-price">₱{{ number_format($product['price']) }}</div>
      <div style="margin-top:8px;font-size:11px;color:#666;">
        Stock: <strong>{{ $product['stock'] }}</strong>
        @if($product['stock'] == 0)
          <span class="badge b-out">OUT</span>
        @elseif($product['stock'] <= 5)
          <span class="badge b-low">LOW</span>
        @else
          <span class="badge b-instock">IN STOCK</span>
        @endif
      </div>
      <div style="margin-top:10px;display:flex;gap:4px;">
        <button class="act" onclick="editProd({{ $index }})">✏ Edit</button>
        <button class="act danger" onclick="if(confirm('Delete?')) deleteProd({{ $index }})">🗑 Delete</button>
      </div>
    </div>
  </div>
  @endforeach
</div>

<!-- TABLE VIEW -->
<div style="margin-top:32px;">
  <div class="card">
    <div class="card-header">
      <div class="card-title">All Products</div>
      <input type="text" class="tbl-search" placeholder="Search products..." onkeyup="filterTbl(this, 'prodTbl')">
    </div>
    <table class="tbl">
      <thead>
        <tr>
          <th>Product</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="prodTbl">
        @foreach($products as $index => $product)
        <tr>
          <td><strong>{{ $product['name'] }}</strong></td>
          <td>{{ $product['category'] }}</td>
          <td>₱{{ number_format($product['price']) }}</td>
          <td>{{ $product['stock'] }} units</td>
          <td>
            @if($product['stock'] == 0)
              <span class="badge b-out">OUT OF STOCK</span>
            @elseif($product['stock'] <= 5)
              <span class="badge b-low">LOW STOCK</span>
            @else
              <span class="badge b-instock">IN STOCK</span>
            @endif
          </td>
          <td>
            <button class="act" onclick="editProd({{ $index }})">✏ Edit</button>
            <button class="act danger" onclick="if(confirm('Delete this product?')) deleteProd({{ $index }})">🗑 Delete</button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection

@section('modals')
<!-- ADD/EDIT PRODUCT MODAL -->
<div class="overlay" id="addProdModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title">Add Product</div>
      <button class="modal-x" onclick="closeModal('addProdModal')">×</button>
    </div>
    <form method="POST" action="{{ route('products.store') }}" onsubmit="return validateProductForm()">
      @csrf
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Product Name *</label>
          <input type="text" id="pName" name="name" class="form-input" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Category *</label>
            <select id="pCat" name="category" class="form-select" required>
              <option value="">Choose category...</option>
              <option value="Lips">Lips</option>
              <option value="Eyes">Eyes</option>
              <option value="Face">Face</option>
              <option value="Cheeks">Cheeks</option>
              <option value="Skincare">Skincare</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Price (₱) *</label>
            <input type="number" id="pPrice" name="price" class="form-input" step="1" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Stock Quantity *</label>
          <input type="number" id="pStock" name="stock" class="form-input" value="0" required>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea id="pDesc" name="description" class="form-textarea"></textarea>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-outline" onclick="closeModal('addProdModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Product</button>
      </div>
    </form>
  </div>
</div>
@endsection

<script>
function validateProductForm() {
  const name = document.getElementById('pName').value.trim();
  const price = parseFloat(document.getElementById('pPrice').value);
  const stock = parseInt(document.getElementById('pStock').value);
  
  if (!name || !price || isNaN(stock)) {
    toast('Please fill all required fields', 'error');
    return false;
  }
  return true;
}

function editProd(index) {
  // In a real app, this would fetch and populate the form
  toast('Edit functionality coming soon!', 'warning');
}

function deleteProd(index) {
  toast('Product deleted', 'error');
  location.reload();
}
</script>
