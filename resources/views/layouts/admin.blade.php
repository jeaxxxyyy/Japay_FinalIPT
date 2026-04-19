<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Glamour — Cosmetics & Beauty</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
:root {
  --rose:#c2748a;--rose-light:#f4dde4;--rose-dark:#8a3f55;
  --cream:#fdf6f0;--gold:#c9a84c;--gold-light:#f5ecd5;
  --charcoal:#2c2c2c;--muted:#7a6f6a;--white:#ffffff;
  --surface:#faf8f6;--border:rgba(194,116,138,0.18);
  --shadow:0 2px 20px rgba(194,116,138,0.1);
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--charcoal);min-height:100vh;}

/* SIDEBAR */
#appShell{display:flex;min-height:100vh;}
.sidebar{width:230px;flex-shrink:0;background:#fff;border-right:1px solid var(--border);display:flex;flex-direction:column;height:100vh;position:sticky;top:0;}
.sb-logo{padding:22px 20px 16px;border-bottom:1px solid var(--border);}
.sb-logo .brand{font-family:'Cormorant Garamond',serif;font-size:24px;color:var(--rose-dark);}
.sb-logo .sub{font-size:9px;letter-spacing:3px;text-transform:uppercase;color:var(--muted);margin-top:2px;}
.sb-user{padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--rose);color:#fff;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;flex-shrink:0;}
.user-name{font-size:13px;font-weight:500;}
.user-role{font-size:10px;padding:2px 8px;background:var(--rose-light);color:var(--rose-dark);border-radius:20px;display:inline-block;margin-top:2px;font-weight:500;}
.nav{flex:1;padding:12px 8px;overflow-y:auto;}
.nav-section{font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);padding:7px 10px 4px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:8px 10px;border-radius:8px;cursor:pointer;font-size:13px;color:var(--charcoal);border:none;background:none;width:100%;text-align:left;transition:all .15s;margin-bottom:1px;text-decoration:none;}
.nav-item:hover{background:var(--rose-light);color:var(--rose-dark);}
.nav-item.active{background:var(--rose);color:#fff;}
.nav-icon{width:17px;text-align:center;font-size:14px;}
.sb-footer{padding:14px 20px;border-top:1px solid var(--border);}
.logout-btn{width:100%;padding:8px;border:1px solid var(--border);border-radius:8px;background:none;color:var(--muted);font-size:12px;cursor:pointer;transition:all .15s;font-family:'DM Sans',sans-serif;}
.logout-btn:hover{border-color:var(--rose);color:var(--rose-dark);background:var(--rose-light);}

/* MAIN */
.main{flex:1;min-width:0;display:flex;flex-direction:column;}
.topbar{background:#fff;border-bottom:1px solid var(--border);padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-title{font-family:'Cormorant Garamond',serif;font-size:22px;}
.topbar-actions{display:flex;gap:8px;}
.content{padding:28px;flex:1;overflow-y:auto;}

/* BUTTONS */
.btn{padding:8px 16px;border-radius:8px;border:none;font-size:13px;font-family:'DM Sans',sans-serif;cursor:pointer;font-weight:500;transition:all .15s;text-decoration:none;display:inline-block;}
.btn-primary{background:var(--rose);color:#fff;}.btn-primary:hover{background:var(--rose-dark);}
.btn-primary:disabled{opacity:.5;cursor:not-allowed;}
.btn-outline{background:none;border:1px solid var(--border);color:var(--charcoal);}.btn-outline:hover{border-color:var(--rose);color:var(--rose-dark);}
.btn-gold{background:var(--gold);color:#fff;}.btn-gold:hover{background:#a8893e;}
.btn-danger{background:#c0392b;color:#fff;}.btn-danger:hover{background:#922b21;}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.stat-card{background:#fff;border-radius:12px;padding:18px 22px;border:1px solid var(--border);box-shadow:var(--shadow);}
.stat-label{font-size:10px;text-transform:uppercase;letter-spacing:1px;color:var(--muted);}
.stat-value{font-family:'Cormorant Garamond',serif;font-size:30px;color:var(--charcoal);margin:4px 0 2px;}
.stat-change{font-size:11px;color:#27ae60;}.stat-change.down{color:#c0392b;}

/* CARDS & TABLES */
.card{background:#fff;border-radius:12px;border:1px solid var(--border);box-shadow:var(--shadow);overflow:hidden;}
.card-header{padding:14px 22px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-title{font-weight:600;font-size:14px;}
.card-body{padding:20px 22px;}
.tbl{width:100%;border-collapse:collapse;}
.tbl th{text-align:left;padding:10px 22px;font-size:10px;text-transform:uppercase;letter-spacing:1px;color:var(--muted);background:var(--surface);font-weight:500;}
.tbl td{padding:12px 22px;font-size:13px;border-bottom:1px solid var(--border);}
.tbl tr:last-child td{border-bottom:none;}
.tbl tr:hover td{background:var(--cream);}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.tbl-search{padding:7px 12px;border:1px solid var(--border);border-radius:7px;font-size:12px;font-family:'DM Sans',sans-serif;width:200px;outline:none;}
.tbl-search:focus{border-color:var(--rose);}

/* BADGES */
.badge{padding:3px 9px;border-radius:20px;font-size:10px;font-weight:600;display:inline-block;}
.b-admin{background:#fce4d6;color:#c0392b;}
.b-manager{background:var(--gold-light);color:#7d6010;}
.b-staff{background:var(--rose-light);color:var(--rose-dark);}
.b-customer{background:#e8f5e9;color:#1b5e20;}
.b-active{background:#e8f5e9;color:#1b5e20;}
.b-instock{background:#e8f5e9;color:#1b5e20;}
.b-low{background:#fff8e1;color:#e65100;}
.b-out{background:#fce4e4;color:#c0392b;}
.b-pending{background:#fff8e1;color:#e65100;}
.b-completed{background:#e8f5e9;color:#1b5e20;}
.b-cancelled{background:#fce4e4;color:#c0392b;}

/* ACTION BUTTONS */
.act{padding:4px 10px;border-radius:5px;border:1px solid var(--border);background:none;font-size:11px;cursor:pointer;transition:all .15s;margin-right:3px;color:var(--charcoal);font-family:'DM Sans',sans-serif;}
.act:hover{border-color:var(--rose);color:var(--rose-dark);background:var(--rose-light);}
.act.danger:hover{border-color:#c0392b;color:#c0392b;background:#fce4e4;}

/* FORM */
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:12px;font-weight:500;margin-bottom:5px;}
.form-input,.form-select,.form-textarea{width:100%;padding:9px 12px;border:1px solid var(--border);border-radius:8px;font-size:13px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .15s;background:#fff;color:var(--charcoal);}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--rose);}
.form-textarea{min-height:80px;resize:vertical;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}

/* PRODUCTS */
.product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(185px,1fr));gap:18px;}
.prod-card{background:#fff;border-radius:14px;border:1px solid var(--border);box-shadow:var(--shadow);overflow:hidden;cursor:pointer;transition:transform .2s,box-shadow .2s;}
.prod-card:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(194,116,138,.18);}
.prod-img{width:100%;height:140px;background:var(--rose-light);display:flex;align-items:center;justify-content:center;font-size:44px;}
.prod-info{padding:13px 15px;}
.prod-name{font-weight:500;font-size:13px;margin-bottom:3px;}
.prod-cat{font-size:11px;color:var(--muted);margin-bottom:7px;}
.prod-price{font-family:'Cormorant Garamond',serif;font-size:18px;color:var(--rose-dark);}

/* MODAL */
.overlay{display:none;position:fixed;inset:0;background:rgba(44,44,44,.45);z-index:1000;align-items:center;justify-content:center;}
.overlay.open{display:flex;}
.modal{background:#fff;border-radius:16px;width:500px;max-width:95vw;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.2);}
.modal-head{padding:20px 26px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.modal-title{font-family:'Cormorant Garamond',serif;font-size:20px;}
.modal-x{width:30px;height:30px;border-radius:50%;border:1px solid var(--border);background:none;cursor:pointer;font-size:16px;color:var(--muted);transition:all .15s;}
.modal-x:hover{background:var(--rose-light);color:var(--rose-dark);border-color:var(--rose);}
.modal-body{padding:20px 26px;}
.modal-foot{padding:12px 26px 20px;display:flex;gap:8px;justify-content:flex-end;}

/* TOAST */
.toast{position:fixed;bottom:22px;right:22px;z-index:9999;background:var(--charcoal);color:#fff;padding:11px 18px;border-radius:10px;font-size:13px;transform:translateY(80px);opacity:0;transition:all .3s;pointer-events:none;max-width:300px;}
.toast.show{transform:translateY(0);opacity:1;}
.toast.success{background:#27ae60;}.toast.error{background:#c0392b;}

/* TABS */
.tabs{display:flex;gap:2px;border-bottom:1px solid var(--border);margin-bottom:22px;}
.tab{padding:9px 16px;border:none;background:none;cursor:pointer;font-size:13px;font-family:'DM Sans',sans-serif;color:var(--muted);border-bottom:2px solid transparent;margin-bottom:-1px;transition:all .15s;}
.tab.active{color:var(--rose-dark);border-bottom-color:var(--rose);font-weight:500;}

/* ALERTS */
.alert{padding:11px 16px;border-radius:8px;font-size:13px;margin-bottom:16px;}
.alert-success{background:#e8f5e9;color:#1b5e20;border:1px solid #a5d6a7;}
.alert-error{background:#fce4e4;color:#c0392b;border:1px solid #ef9a9a;}
.alert-warning{background:#fff8e1;color:#e65100;border:1px solid #ffe082;}
</style>
</head>
<body>

<div id="appShell">
  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sb-logo">
      <div class="brand">✦ Glamour</div>
      <div class="sub">Cosmetics & Beauty</div>
    </div>

    <div class="sb-user">
      <div class="avatar" id="sbAvatar">{{ auth()->user()->name[0] ?? 'U' }}</div>
      <div>
        <div class="user-name" id="sbName">{{ auth()->user()->name ?? 'User' }}</div>
        <div class="user-role" id="sbRole">{{ auth()->user()->role ?? 'Admin' }}</div>
      </div>
    </div>

    <div class="nav">
      <div class="nav-section">Overview</div>
      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="nav-icon">◆</span> Dashboard
      </a>

      <div class="nav-section">Catalog</div>
      <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
        <span class="nav-icon">💄</span> Products
      </a>
      <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
        <span class="nav-icon">◯◯</span> Categories
      </a>

      <div class="nav-section">Sales</div>
      <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
        <span class="nav-icon">🛍</span> Orders
      </a>

      <div class="nav-section">Finance</div>
      <a href="{{ route('soa.index') }}" class="nav-item {{ request()->routeIs('soa.*') ? 'active' : '' }}">
        <span class="nav-icon">📋</span> SOA
      </a>

      <div class="nav-section">Users</div>
      <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <span class="nav-icon">👤</span> Users
      </a>

      <div class="nav-section">Tools</div>
      <a href="{{ route('email.index') }}" class="nav-item {{ request()->routeIs('email.*') ? 'active' : '' }}">
        <span class="nav-icon">✉</span> Email
      </a>
      <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <span class="nav-icon">📊</span> Reports
      </a>
    </div>

    <div class="sb-footer">
      <button class="logout-btn" onclick="handleLogout()">← Sign Out</button>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    <div class="topbar">
      <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
      <div class="topbar-actions" id="topActions">
        @yield('actions')
      </div>
    </div>

    <div class="content">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
      @endif

      @yield('content')
    </div>
  </div>
</div>

<!-- MODALS - Yield for child views to add their own -->
@yield('modals')

<div class="toast" id="toastEl"></div>

<script>
function toast(msg, type = '') {
  const el = document.getElementById('toastEl');
  el.textContent = msg;
  el.className = 'toast show ' + type;
  setTimeout(() => el.classList.remove('show'), 3000);
}

function handleLogout() {
  if (confirm('Are you sure you want to sign out?')) {
    toast('Signed out!', 'success');
    window.location.href = '/';
  }
}

function openModal(id) {
  document.getElementById(id).classList.add('open');
}

function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}

document.querySelectorAll('.overlay').forEach(m => {
  m.addEventListener('click', e => {
    if (e.target === m) m.classList.remove('open');
  });
});

function filterTbl(input, tbodyId) {
  const filter = input.value.toLowerCase();
  const tbody = document.getElementById(tbodyId);
  if (!tbody) return;
  const rows = tbody.querySelectorAll('tr');
  rows.forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
  });
}
</script>
</body>
</html>
