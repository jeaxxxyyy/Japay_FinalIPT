@extends('layouts.admin')

@section('title', 'User Management')

@section('actions')
<button class="btn btn-primary" onclick="openModal('addUserModal')">+ Add User</button>
@endsection

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">All Users</div>
    <input type="text" class="tbl-search" placeholder="Search users..." onkeyup="filterTbl(this, 'userTbl')">
  </div>
  <table class="tbl">
    <thead>
      <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="userTbl">
      @foreach($users as $index => $user)
      <tr>
        <td><strong>{{ $user['name'] }}</strong></td>
        <td>{{ $user['email'] }}</td>
        <td><span class="badge b-{{ strtolower($user['role']) }}">{{ $user['role'] }}</span></td>
        <td><span class="badge b-active">{{ $user['status'] }}</span></td>
        <td>
          <button class="act" onclick="editUser({{ $index }})">✏ Edit</button>
          <button class="act" onclick="viewPerms({{ $index }})">🔐 Perms</button>
          <button class="act danger" onclick="if(confirm('Delete this user?')) deleteUser({{ $index }})">🗑 Delete</button>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection

@section('modals')
<!-- ADD USER MODAL -->
<div class="overlay" id="addUserModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title">Add User</div>
      <button class="modal-x" onclick="closeModal('addUserModal')">×</button>
    </div>
    <form method="POST" action="{{ route('users.store') }}" onsubmit="return validateUserForm()">
      @csrf
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Full Name *</label>
          <input type="text" id="uName" name="name" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address *</label>
          <input type="email" id="uEmail" name="email" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password *</label>
          <input type="password" id="uPass" name="password" class="form-input" required>
        </div>
        <div class="form-group">
          <label class="form-label">Role *</label>
          <select id="uRole" name="role" class="form-select" onchange="updatePerms(this.value)" required>
            <option value="">Select role...</option>
            <option value="Admin">Admin</option>
            <option value="Manager">Manager</option>
            <option value="Staff">Staff</option>
            <option value="Customer">Customer</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Permissions</label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
              <input type="checkbox" id="pm_products" name="permissions[]" value="products"> Products
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
              <input type="checkbox" id="pm_orders" name="permissions[]" value="orders"> Orders
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
              <input type="checkbox" id="pm_users" name="permissions[]" value="users"> Users
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
              <input type="checkbox" id="pm_reports" name="permissions[]" value="reports"> Reports
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
              <input type="checkbox" id="pm_email" name="permissions[]" value="email"> Email
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer;">
              <input type="checkbox" id="pm_soa" name="permissions[]" value="soa"> SOA
            </label>
          </div>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-outline" onclick="closeModal('addUserModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Add User</button>
      </div>
    </form>
  </div>
</div>

<!-- PERMISSIONS MODAL -->
<div class="overlay" id="viewPermModal">
  <div class="modal">
    <div class="modal-head">
      <div class="modal-title" id="permTitle">Permissions</div>
      <button class="modal-x" onclick="closeModal('viewPermModal')">×</button>
    </div>
    <div class="modal-body" id="permBody"></div>
    <div class="modal-foot">
      <button type="button" class="btn btn-outline" onclick="closeModal('viewPermModal')">Close</button>
    </div>
  </div>
</div>
@endsection

<script>
const ROLE_PERMS = {
  'Admin': ['products', 'orders', 'users', 'reports', 'email', 'soa'],
  'Manager': ['products', 'orders', 'reports', 'email', 'soa'],
  'Staff': ['products', 'orders'],
  'Customer': []
};

function validateUserForm() {
  const name = document.getElementById('uName').value.trim();
  const email = document.getElementById('uEmail').value.trim();
  const role = document.getElementById('uRole').value;
  
  if (!name || !email || !role) {
    toast('Fill all required fields', 'error');
    return false;
  }
  return true;
}

function updatePerms(role) {
  const perms = ROLE_PERMS[role] || [];
  ['products', 'orders', 'users', 'reports', 'email', 'soa'].forEach(p => {
    const cb = document.getElementById('pm_' + p);
    if (cb) cb.checked = perms.includes(p);
  });
}

function editUser(index) {
  toast('Edit functionality coming soon!', 'warning');
}

function deleteUser(index) {
  toast('User deleted', 'error');
  location.reload();
}

function viewPerms(index) {
  const users = @json($users);
  const u = users[index];
  document.getElementById('permTitle').textContent = u.name + ' — Permissions';
  document.getElementById('permBody').innerHTML = `
    <p style="font-size:13px;color:#7a6f6a;margin-bottom:14px">Role: <strong>${u.role}</strong></p>
    <p style="font-size:12px;color:#555;">Permissions: ${u.role === 'Admin' ? 'All' : u.role === 'Manager' ? 'Products, Orders, Reports, Email, SOA' : 'Products, Orders'}</p>
  `;
  openModal('viewPermModal');
}
</script>
