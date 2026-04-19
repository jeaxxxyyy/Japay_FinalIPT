<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Statement of Account - Glamour Cosmetics</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose:#c2748a;--rose-light:#f4dde4;--rose-dark:#8a3f55;
            --cream:#fdf6f0;--gold:#c9a84c;--gold-light:#f5ecd5;
            --charcoal:#2c2c2c;--muted:#7a6f6a;--white:#ffffff;
            --surface:#faf8f6;--border:rgba(194,116,138,0.18);
            --shadow:0 2px 20px rgba(194,116,138,0.1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); color: var(--charcoal); }
        .container { max-width: 1400px; margin: 0 auto; padding: 28px; }
        
        .header { background: linear-gradient(135deg, var(--rose-dark) 0%, var(--rose) 100%); color: #fff; padding: 34px 36px; border-radius: 14px; margin-bottom: 28px; box-shadow: var(--shadow); }
        .header h1 { font-family: 'Cormorant Garamond', serif; font-size: 28px; letter-spacing: 2px; margin-bottom: 3px; }
        .header p { font-size: 12px; opacity: 0.8; letter-spacing: 1px; }
        
        .toolbar { background: #fff; padding: 18px 22px; border-radius: 12px; margin-bottom: 24px; border: 1px solid var(--border); box-shadow: var(--shadow); display: flex; gap: 14px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { flex: 1; min-width: 200px; }
        .form-label { display: block; font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 5px; }
        .form-input { width: 100%; padding: 10px 14px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; font-family: 'DM Sans', sans-serif; outline: none; transition: border-color 0.15s; }
        .form-input:focus { border-color: var(--rose); }
        
        .btn { padding: 9px 18px; border: none; border-radius: 8px; cursor: pointer; font-weight: 500; transition: all 0.15s; font-family: 'DM Sans', sans-serif; font-size: 13px; }
        .btn-primary { background: var(--rose); color: #fff; }
        .btn-primary:hover { background: var(--rose-dark); }
        .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }
        .btn-gold { background: var(--gold); color: #fff; }
        .btn-gold:hover { background: #a8893e; }
        
        .card { background: #fff; border-radius: 12px; border: 1px solid var(--border); box-shadow: var(--shadow); overflow: hidden; margin-bottom: 24px; }
        .card-header { padding: 18px 22px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-weight: 600; font-size: 14px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 12px 22px; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); background: var(--surface); font-weight: 600; }
        td { padding: 14px 22px; font-size: 13px; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: var(--cream); }
        
        .badge { padding: 4px 11px; border-radius: 20px; font-size: 10px; font-weight: 600; display: inline-block; }
        .b-draft { background: #fff3cd; color: #856404; }
        .b-sent { background: #d4edda; color: #155724; }
        
        .checkbox { margin-right: 10px; accent-color: var(--rose); }
        .amount { color: var(--rose); font-weight: 600; text-align: right; }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; display: none; border-left: 4px solid; }
        .alert.show { display: block; }
        .alert-success { background: #e8f5e9; color: #1b5e20; border-color: #27ae60; }
        .alert-error { background: #fce4e4; color: #c0392b; border-color: #c0392b; }
        
        .action-btn { padding: 6px 12px; border-radius: 6px; border: 1px solid var(--border); background: none; font-size: 12px; cursor: pointer; transition: all 0.15s; font-family: 'DM Sans', sans-serif; color: var(--charcoal); margin-right: 4px; }
        .action-btn:hover { border-color: var(--rose); color: var(--rose-dark); background: var(--rose-light); }
        
        /* SOA DOCUMENT */
        .soa-doc { background: #fff; border-radius: 14px; overflow: hidden; border: 1px solid var(--border); max-width: 660px; box-shadow: var(--shadow); margin: 0 auto; }
        .soa-head { background: linear-gradient(135deg, var(--rose-dark), var(--rose)); padding: 34px 36px; text-align: center; color: #fff; }
        .soa-brand { font-family: 'Cormorant Garamond', serif; font-size: 28px; letter-spacing: 2px; }
        .soa-tagline { font-size: 12px; opacity: 0.8; letter-spacing: 1px; margin-top: 3px; }
        .soa-doctitle { margin-top: 16px; font-size: 16px; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 14px; }
        .soa-body { padding: 28px 34px; }
        .soa-meta { display: flex; justify-content: space-between; margin-bottom: 22px; }
        .meta-lbl { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); margin-bottom: 3px; }
        .meta-val { font-size: 13px; font-weight: 500; }
        .soa-section { font-size: 14px; color: var(--rose-dark); border-bottom: 2px solid var(--rose-light); padding-bottom: 7px; margin-bottom: 12px; font-weight: 600; margin-top: 16px; }
        .soa-summary { background: linear-gradient(135deg, #fdf6f0, #f4dde4); border: 1px solid #f0d0da; border-radius: 10px; padding: 18px 22px; margin-bottom: 20px; }
        .sum-row { display: flex; justify-content: space-between; font-size: 13px; color: #555; margin-bottom: 6px; }
        .sum-row.total { border-top: 1px solid #e0b8c4; padding-top: 9px; margin-top: 4px; font-size: 16px; font-weight: 600; color: var(--rose-dark); }
        .soa-foot { background: var(--charcoal); padding: 20px 36px; text-align: center; color: #aaa; }
        .soa-foot-brand { font-family: 'Cormorant Garamond', serif; font-size: 18px; color: var(--rose); margin-bottom: 4px; }
        .soa-foot p { font-size: 11px; line-height: 1.8; }
        
        /* MODAL */
        .overlay { display: none; position: fixed; inset: 0; background: rgba(44,44,44,0.45); z-index: 1000; align-items: center; justify-content: center; }
        .overlay.open { display: flex; }
        .modal { background: #fff; border-radius: 16px; width: 700px; max-width: 95vw; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .modal-head { padding: 20px 26px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .modal-title { font-family: 'Cormorant Garamond', serif; font-size: 20px; }
        .modal-x { width: 30px; height: 30px; border-radius: 50%; border: 1px solid var(--border); background: none; cursor: pointer; font-size: 16px; color: var(--muted); transition: all 0.15s; }
        .modal-x:hover { background: var(--rose-light); color: var(--rose-dark); border-color: var(--rose); }
        .modal-body { padding: 20px 26px; max-height: 60vh; overflow-y: auto; }
        .modal-foot { padding: 12px 26px 20px; display: flex; gap: 8px; justify-content: flex-end; flex-wrap: wrap; }
        
        .tbl-search { width: 200px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 24px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 18px 22px; border: 1px solid var(--border); box-shadow: var(--shadow); }
        .stat-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); }
        .stat-value { font-family: 'Cormorant Garamond', serif; font-size: 30px; color: var(--charcoal); margin: 4px 0 2px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✦ Glamour Cosmetics</h1>
            <p>Statement of Account Management</p>
        </div>

        <div id="alert" class="alert"></div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Customers</div>
                <div class="stat-value" id="totalCustomers">3</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Amount</div>
                <div class="stat-value" id="totalAmount">₱0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Sent</div>
                <div class="stat-value" id="sentCount">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Draft</div>
                <div class="stat-value" id="draftCount">0</div>
            </div>
        </div>

        <div class="toolbar">
            <div class="form-group">
                <label class="form-label">Billing Period</label>
                <input type="text" id="period" class="form-input" value="{{ $billingPeriod }}" placeholder="e.g., April 2026">
            </div>
            <button id="bulkSendBtn" class="btn btn-primary" disabled>✉ Send Bulk SOA (<span id="selectedCount">0</span>)</button>
            <button class="btn btn-gold" onclick="printAllSOA()">🖨 Print All</button>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title">Customers & Statement of Accounts</div>
                <input type="text" id="searchTbl" class="form-input tbl-search" placeholder="Search customers...">
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px"><input type="checkbox" id="selectAll" class="checkbox"></th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Orders</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th style="width: 140px">Actions</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                </tbody>
            </table>
        </div>
    </div>

    <!-- SOA PREVIEW MODAL -->
    <div class="overlay" id="soaPreviewModal">
        <div class="modal">
            <div class="modal-head">
                <div class="modal-title">Statement of Account Preview</div>
                <button class="modal-x" onclick="closeModal('soaPreviewModal')">×</button>
            </div>
            <div class="modal-body" id="soaPreviewContent">
            </div>
            <div class="modal-foot">
                <button class="btn btn-primary" id="sendCurrentBtn" onclick="sendCurrentSOA()">✉ Send via Email</button>
                <button class="btn btn-gold" id="downloadPdfBtn" onclick="downloadPDF()">⬇ Download PDF</button>
            </div>
        </div>
    </div>

    <script type="application/json" id="page-data">
{!! $usersJson !!}
    </script>

    <script>
        const pageData = JSON.parse(document.getElementById('page-data').textContent);
        const users = pageData.props.users;
        let selectedUsers = new Set();
        let currentSOACustomer = null;

        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount);
        }

        function showAlert(message, type = 'success') {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.className = `alert show alert-${type}`;
            setTimeout(() => alert.classList.remove('show'), 4000);
        }

        function updateStats() {
            const total = users.reduce((s, u) => s + u.total_amount, 0);
            const sent = users.filter(u => u.soa_status === 'sent').length;
            const draft = users.filter(u => u.soa_status === 'draft').length;
            document.getElementById('totalCustomers').textContent = users.length;
            document.getElementById('totalAmount').textContent = '₱' + formatCurrency(total);
            document.getElementById('sentCount').textContent = sent;
            document.getElementById('draftCount').textContent = draft;
        }

        function renderTable() {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td><input type="checkbox" class="checkbox user-checkbox" data-user-id="${user.id}" onchange="toggleUser(${user.id})"></td>
                    <td><strong>${user.name}</strong></td>
                    <td>${user.email}</td>
                    <td>${user.orders.length}</td>
                    <td class="amount">₱${formatCurrency(user.total_amount)}</td>
                    <td><span class="badge b-${user.soa_status || 'draft'}">${(user.soa_status || 'draft').toUpperCase()}</span></td>
                    <td>
                        <button class="action-btn" onclick="previewSOA(${user.id})" title="Preview">👁 View</button>
                        <a href="/soa/${user.soa_id}/pdf?download=1" class="action-btn" title="Download PDF" style="text-decoration: none;">📄</a>
                        <form style="display:inline" action="/soa/${user.soa_id}/send" method="POST" onsubmit="event.preventDefault(); sendForm(this)">
                            @csrf
                            <button class="action-btn" type="submit" ${user.soa_status === 'sent' ? 'disabled' : ''} title="Send">✉ Send</button>
                        </form>
                    </td>
                </tr>
            `).join('');
            updateStats();
        }

        function toggleUser(userId) {
            if (selectedUsers.has(userId)) selectedUsers.delete(userId);
            else selectedUsers.add(userId);
            updateSelectAll();
            updateBulkButton();
        }

        function updateSelectAll() {
            const allCheckboxes = document.querySelectorAll('.user-checkbox');
            const selectAllCheckbox = document.getElementById('selectAll');
            selectAllCheckbox.checked = allCheckboxes.length > 0 && Array.from(allCheckboxes).every(cb => cb.checked);
        }

        function updateBulkButton() {
            document.getElementById('selectedCount').textContent = selectedUsers.size;
            document.getElementById('bulkSendBtn').disabled = selectedUsers.size === 0;
        }

        document.getElementById('selectAll').addEventListener('change', (e) => {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            if (e.target.checked) {
                selectedUsers = new Set(users.map(u => u.id));
                checkboxes.forEach(cb => cb.checked = true);
            } else {
                selectedUsers.clear();
                checkboxes.forEach(cb => cb.checked = false);
            }
            updateBulkButton();
        });

        document.getElementById('bulkSendBtn').addEventListener('click', () => {
            const period = document.getElementById('period').value;
            const userIds = Array.from(selectedUsers);
            
            if (userIds.length === 0) {
                showAlert('Please select at least one customer', 'error');
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/soa/bulk/send';
            form.style.display = 'none';
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
            form.appendChild(csrfInput);

            const periodInput = document.createElement('input');
            periodInput.type = 'hidden';
            periodInput.name = 'period';
            periodInput.value = period;
            form.appendChild(periodInput);

            userIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            showAlert(`✓ Queued ${userIds.length} SOA emails with 5-second intervals!`);
            form.submit();
        });

        document.getElementById('searchTbl').addEventListener('keyup', (e) => {
            const query = e.target.value.toLowerCase();
            document.querySelectorAll('#tableBody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });

        function buildSOADoc(customer) {
            const orders = customer.orders.map(o => `
                <tr>
                    <td>${o.product_name}</td>
                    <td>${o.ordered_at}</td>
                    <td style="text-align: right; color: var(--rose); font-weight: 600;">₱${formatCurrency(o.amount)}</td>
                </tr>
            `).join('');
            
            const total = customer.orders.reduce((s, o) => s + o.amount, 0);
            
            return `
                <div class="soa-doc">
                    <div class="soa-head">
                        <div class="soa-brand">✦ GLAMOUR</div>
                        <div class="soa-tagline">COSMETICS & BEAUTY</div>
                        <div class="soa-doctitle">STATEMENT OF ACCOUNT</div>
                    </div>
                    <div class="soa-body">
                        <div class="soa-meta">
                            <div>
                                <div class="meta-lbl">Bill To</div>
                                <div class="meta-val">${customer.name}</div>
                                <div class="meta-val" style="font-size: 12px; color: var(--muted);">${customer.email}</div>
                            </div>
                            <div>
                                <div class="meta-lbl">Period</div>
                                <div class="meta-val">${document.getElementById('period').value}</div>
                            </div>
                        </div>

                        <div class="soa-section">Orders & Transactions</div>
                        <table style="width: 100%; margin-bottom: 16px; border-collapse: collapse;">
                            <thead style="background: var(--surface);">
                                <tr>
                                    <th style="padding: 8px; text-align: left; font-size: 11px; border: none;">Product</th>
                                    <th style="padding: 8px; text-align: left; font-size: 11px; border: none;">Date</th>
                                    <th style="padding: 8px; text-align: right; font-size: 11px; border: none;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${orders}
                            </tbody>
                        </table>

                        <div class="soa-summary">
                            <div class="sum-row">
                                <span>Subtotal</span>
                                <span>₱${formatCurrency(total)}</span>
                            </div>
                            <div class="sum-row">
                                <span>Tax (0%)</span>
                                <span>₱0.00</span>
                            </div>
                            <div class="sum-row total">
                                <span>TOTAL DUE</span>
                                <span>₱${formatCurrency(total)}</span>
                            </div>
                        </div>

                        <div style="background: var(--rose-light); padding: 10px 14px; border-radius: 7px; font-size: 12px; color: var(--muted); line-height: 1.6;">
                            <strong>Payment Terms:</strong> Due within 30 days. Thank you for your business!
                        </div>
                    </div>
                    <div class="soa-foot">
                        <div class="soa-foot-brand">✦ GLAMOUR</div>
                        <p>Cosmetics & Beauty Supplies<br>customer@glamour.com | +63 (0) 2 123-4567<br>© 2026 All rights reserved</p>
                    </div>
                </div>
            `;
        }

        function previewSOA(userId) {
            const user = users.find(u => u.id === userId);
            if (!user) return;
            currentSOACustomer = user;
            document.getElementById('soaPreviewContent').innerHTML = buildSOADoc(user);
            openModal('soaPreviewModal');
        }

        function downloadPDF() {
            if (!currentSOACustomer) return;
            window.location.href = `/soa/${currentSOACustomer.soa_id}/pdf?download=1`;
        }

        function sendCurrentSOA() {
            if (!currentSOACustomer) return;
            showAlert('✓ SOA email queued for sending');
            setTimeout(() => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/soa/${currentSOACustomer.soa_id}/send`;
                form.style.display = 'none';
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = document.querySelector('meta[name="csrf-token"]').content;
                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            }, 500);
        }

        function sendForm(form) {
            showAlert('✓ SOA email queued for sending');
            setTimeout(() => form.submit(), 500);
        }

        function printAllSOA() {
            showAlert('Opening print preview...');
            window.location.href = '/soa/print-all?period=' + encodeURIComponent(document.getElementById('period').value);
        }

        function openModal(id) { document.getElementById(id).classList.add('open'); }
        function closeModal(id) { document.getElementById(id).classList.remove('open'); }
        document.querySelectorAll('.overlay').forEach(m => m.addEventListener('click', e => {
            if (e.target === m) m.classList.remove('open');
        }));

        renderTable();
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Statement of Account - Cosmetic Store</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .controls { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 20px; align-items: flex-end; }
        .form-group { flex: 1; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; text-transform: uppercase; color: #666; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: all 0.2s; }
        .btn-primary { background: #e11d48; color: white; }
        .btn-primary:hover { background: #be123c; }
        .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th { background: #f9fafb; padding: 12px; text-align: left; font-size: 12px; font-weight: 600; text-transform: uppercase; color: #666; border-bottom: 1px solid #eee; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover td { background: #faf9f7; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .badge-draft { background: #fff3cd; color: #856404; }
        .badge-sent { background: #d4edda; color: #155724; }
        .action-btn { background: none; border: none; cursor: pointer; font-size: 16px; padding: 4px 8px; border-radius: 4px; margin-right: 4px; }
        .action-btn:hover { background: #f0f0f0; }
        .action-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .alert { padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; display: none; }
        .alert.show { display: block; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .checkbox { margin-right: 12px; }
        .amount { color: #667eea; font-weight: 600; text-align: right; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✦ Glamour Cosmetics</h1>
            <p>Statement of Account Management</p>
        </div>

        <div id="alert" class="alert"></div>

        <div class="controls">
            <div class="form-group">
                <label>Billing Period</label>
                <input type="text" id="period" value="{{ $billingPeriod }}" placeholder="e.g., April 2026">
            </div>
            <button id="bulkSendBtn" class="btn btn-primary" disabled>✉ Send Bulk SOA (<span id="selectedCount">0</span>)</button>
            <a href="/soa/print/all?period={{ urlencode($billingPeriod) }}" class="btn btn-primary" style="text-decoration: none; display: inline-block;">📄 Print All PDF</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 40px"><input type="checkbox" id="selectAll" class="checkbox"></th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Orders</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th style="width: 100px">Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
            </tbody>
        </table>
    </div>

    <script type="application/json" id="page-data">
        {!! $usersJson !!}
    </script>

    <script>
        // Load initial data
        const pageData = JSON.parse(document.getElementById('page-data').textContent);
        const users = pageData.props.users;
        let selectedUsers = new Set();

        function formatCurrency(amount) {
            return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(amount);
        }

        function showAlert(message, type = 'success') {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.className = `alert show alert-${type}`;
            setTimeout(() => alert.classList.remove('show'), 3000);
        }

        function renderTable() {
            const tbody = document.getElementById('tableBody');
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td><input type="checkbox" class="checkbox user-checkbox" data-user-id="${user.id}" onchange="toggleUser(${user.id})"></td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>${user.orders.length}</td>
                    <td class="amount">₱${formatCurrency(user.total_amount)}</td>
                    <td><span class="badge badge-${user.soa_status || 'draft'}">${(user.soa_status || 'draft').toUpperCase()}</span></td>
                    <td>
                        <button class="action-btn" type="button" onclick="viewDetails(${user.id})" title="View">👁</button>
                        <a href="/soa/${user.soa_id}/pdf?download=1" class="action-btn" title="Download PDF" style="text-decoration: none;">📄</a>
                        <form style="display:inline" action="/soa/${user.soa_id}/send" method="POST" onsubmit="event.preventDefault(); sendForm(this, '✓ SOA email queued for sending')">
                            @csrf
                            <button class="action-btn" type="submit" ${user.soa_status === 'sent' ? 'disabled' : ''} title="Send">✉</button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        function toggleUser(userId) {
            if (selectedUsers.has(userId)) {
                selectedUsers.delete(userId);
            } else {
                selectedUsers.add(userId);
            }
            updateSelectAll();
            updateBulkButton();
        }

        function updateSelectAll() {
            const allCheckboxes = document.querySelectorAll('.user-checkbox');
            const selectAllCheckbox = document.getElementById('selectAll');
            selectAllCheckbox.checked = allCheckboxes.length > 0 && Array.from(allCheckboxes).every(cb => cb.checked);
        }

        function updateBulkButton() {
            document.getElementById('selectedCount').textContent = selectedUsers.size;
            document.getElementById('bulkSendBtn').disabled = selectedUsers.size === 0;
        }

        document.getElementById('selectAll').addEventListener('change', (e) => {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            if (e.target.checked) {
                selectedUsers = new Set(users.map(u => u.id));
                checkboxes.forEach(cb => cb.checked = true);
            } else {
                selectedUsers.clear();
                checkboxes.forEach(cb => cb.checked = false);
            }
            updateBulkButton();
        });

        document.getElementById('bulkSendBtn').addEventListener('click', () => {
            const period = document.getElementById('period').value;
            const userIds = Array.from(selectedUsers);

            if (userIds.length === 0) {
                showAlert('Please select at least one customer', 'error');
                return;
            }

            // Create a hidden form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/soa/bulk/send';
            form.style.display = 'none';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;
            form.appendChild(csrfInput);

            const periodInput = document.createElement('input');
            periodInput.type = 'hidden';
            periodInput.name = 'period';
            periodInput.value = period;
            form.appendChild(periodInput);

            userIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);

            // Show loading message
            showAlert(`✓ Queued ${userIds.length} SOA emails with 5-second intervals!`);

            form.submit();
        });

        function sendForm(form, message) {
            showAlert(message);
            setTimeout(() => form.submit(), 500);
        }

        function viewDetails(userId) {
            const user = users.find(u => u.id === userId);
            let ordersList = user.orders.map(o => `\n  • ${o.product_name}: ₱${formatCurrency(o.amount)}`).join('');
            alert(`${user.name}\n\nEmail: ${user.email}\nOrders: ${user.orders.length}${ordersList}\n\nTotal: ₱${formatCurrency(user.total_amount)}`);
        }

        // Initial render
        renderTable();
    </script>
</body>
</html>
