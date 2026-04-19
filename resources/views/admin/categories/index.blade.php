@extends('layouts.admin')

@section('title', 'Categories')

@section('actions')
<button class="btn btn-primary" onclick="openModal('addCatModal')">+ Add Category</button>
@endsection

@section('content')
<div class="product-grid">
  @foreach($categories as $cat)
  <div class="prod-card">
    <div class="prod-img" style="font-size:64px;">{{ $cat['emoji'] }}</div>
    <div class="prod-info">
      <div class="prod-name">{{ $cat['name'] }}</div>
      <div class="prod-cat">{{ $cat['products'] }} products</div>
      <div style="margin-top:10px;display:flex;gap:4px;">
        <button class="act" onclick="editCat({{ $cat['id'] }})">✏ Edit</button>
        <button class="act danger" onclick="if(confirm('Delete?')) deleteCat({{ $cat['id'] }})">🗑 Delete</button>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection

@section('modals')
<!-- ADD CATEGORY MODAL -->
<div class="overlay" id="addCatModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title">Add Category</div>
      <button class="modal-x" onclick="closeModal('addCatModal')">×</button>
    </div>
    <form method="POST" action="{{ route('categories.store') }}" onsubmit="return validateCatForm()">
      @csrf
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Category Name *</label>
          <input type="text" id="catName" name="name" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">Emoji *</label>
          <input type="text" id="catEmoji" name="emoji" class="form-input" maxlength="2" placeholder="💄" required>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea id="catDesc" name="description" class="form-textarea"></textarea>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-outline" onclick="closeModal('addCatModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Category</button>
      </div>
    </form>
  </div>
</div>
@endsection

<script>
function validateCatForm() {
  const name = document.getElementById('catName').value.trim();
  const emoji = document.getElementById('catEmoji').value.trim();
  
  if (!name || !emoji) {
    toast('Please fill all required fields', 'error');
    return false;
  }
  return true;
}

function editCat(id) {
  toast('Edit functionality coming soon!', 'warning');
}

function deleteCat(id) {
  toast('Category deleted', 'error');
  location.reload();
}
</script>
