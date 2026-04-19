<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Glamour Cosmetics</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --rose: #c2748a;
            --rose-dark: #8a3f55;
            --rose-light: #f4dde4;
            --gold: #c9a84c;
            --cream: #fdf6f0;
            --charcoal: #2c2c2c;
            --muted: #7a6f6a;
            --surface: #faf8f6;
            --border: #ede8e3;
            --success: #27ae60;
            --success-light: #e8f5e9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--charcoal);
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            background: #fff;
            border-right: 1px solid var(--border);
            padding: 24px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 2px 0 8px rgba(0,0,0,0.05);
        }

        .sidebar-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .brand-icon {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            color: var(--rose-dark);
            margin-bottom: 2px;
        }

        .brand-name {
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .brand-tagline {
            font-size: 10px;
            color: var(--muted);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .user-info {
            background: var(--surface);
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 32px;
            text-align: center;
            border: 1px solid var(--border);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rose-dark), var(--rose));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin: 0 auto 8px;
            font-size: 16px;
        }

        .user-name {
            font-weight: 600;
            font-size: 13px;
        }

        .user-role {
            font-size: 11px;
            color: var(--rose);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        .nav-section {
            margin-bottom: 28px;
        }

        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--muted);
            padding: 0 12px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
            color: var(--charcoal);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 4px;
            border: 1px solid transparent;
        }

        .nav-item:hover {
            background: var(--rose-light);
            color: var(--rose-dark);
            border-color: var(--rose);
        }

        .nav-item.active {
            background: linear-gradient(135deg, var(--rose-light), #f8e8eb);
            color: var(--rose-dark);
            border-color: var(--rose);
            font-weight: 600;
        }

        .nav-icon {
            font-size: 16px;
            width: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-divider {
            height: 1px;
            background: var(--border);
            margin: 16px 0;
        }

        .logout-btn {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--charcoal);
            transition: all 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 24px;
        }

        .logout-btn:hover {
            border-color: var(--rose);
            color: var(--rose);
            background: var(--rose-light);
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            flex: 1;
            padding: 32px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .header-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 32px;
            letter-spacing: 1px;
        }

        /* STATS GRID */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.15s;
        }

        .stat-card:hover {
            border-color: var(--rose);
            box-shadow: 0 4px 16px rgba(194,116,138,0.12);
        }

        .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--muted);
            margin-bottom: 8px;
            font-weight: 600;
        }

        .stat-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 36px;
            color: var(--charcoal);
            margin-bottom: 8px;
        }

        .stat-change {
            font-size: 12px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stat-change.positive {
            color: var(--success);
        }

        .stat-change.negative {
            color: #e74c3c;
        }

        .change-arrow {
            font-size: 10px;
        }

        /* TABLES SECTION */
        .section-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .view-all-link {
            font-size: 12px;
            color: var(--rose);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.15s;
        }

        .view-all-link:hover {
            color: var(--rose-dark);
        }

        .card-body {
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            background: var(--surface);
            padding: 12px 24px;
            text-align: left;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 14px 24px;
            border-bottom: 1px solid var(--border);
        }

        tr:hover {
            background: var(--cream);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .order-id {
            font-weight: 600;
            color: var(--rose-dark);
        }

        .customer-name {
            font-weight: 500;
            color: var(--charcoal);
        }

        .product-name {
            font-weight: 500;
        }

        .amount {
            color: var(--rose);
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.completed {
            background: var(--success-light);
            color: var(--success);
        }

        .stock-low {
            color: #e74c3c;
            font-weight: 600;
        }

        .category-badge {
            display: inline-block;
            padding: 4px 10px;
            background: var(--rose-light);
            color: var(--rose-dark);
            border-radius: 4px;
            font-size: 11px;
            font-weight: 500;
        }

        .empty-state {
            padding: 40px 24px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 1400px) {
            .section-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                z-index: 1000;
                width: 240px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .section-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="brand-icon">✦ Glamour</div>
            <div class="brand-name">Glamour</div>
            <div class="brand-tagline">Cosmetics & Beauty</div>
        </div>

        <div class="user-info">
            <div class="user-avatar">SR</div>
            <div class="user-name">Sofia Reyes</div>
            <div class="user-role">Admin</div>
        </div>

        <div class="nav-section">
            <div class="nav-label">Overview</div>
            <a href="#" class="nav-item active">
                <span class="nav-icon">◆</span>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">Catalog</div>
            <a href="#" class="nav-item">
                <span class="nav-icon">💄</span>
                <span>Products</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">◯◯</span>
                <span>Categories</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">Sales</div>
            <a href="#" class="nav-item">
                <span class="nav-icon">🛍</span>
                <span>Orders</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">Finance</div>
            <a href="/soa/demo" class="nav-item">
                <span class="nav-icon">📋</span>
                <span>SOA</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-label">Users</div>
            <a href="#" class="nav-item">
                <span class="nav-icon">👤</span>
                <span>Users</span>
            </a>
        </div>

        <div class="nav-divider"></div>

        <div class="nav-section">
            <div class="nav-label">Tools</div>
        </div>

        <button class="logout-btn">
            <span>← Sign Out</span>
        </button>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main">
        <div class="header">
            <h1 class="header-title">Dashboard</h1>
        </div>

        <!-- STATS GRID -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">₱184K</div>
                <div class="stat-change positive">
                    <span class="change-arrow">↑</span>
                    <span>12% this month</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Total Products</div>
                <div class="stat-value">8</div>
                <div class="stat-change positive">
                    <span class="change-arrow">↑</span>
                    <span>3 new added</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Orders</div>
                <div class="stat-value">5</div>
                <div class="stat-change positive">
                    <span class="change-arrow">↑</span>
                    <span>8% up this week</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-label">Active Users</div>
                <div class="stat-value">4</div>
                <div class="stat-change positive">
                    <span class="change-arrow">↑</span>
                    <span>2 new</span>
                </div>
            </div>
        </div>

        <!-- TABLES SECTION -->
        <div class="section-grid">
            <!-- RECENT ORDERS -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Recent Orders</div>
                    <a href="#" class="view-all-link">View All →</a>
                </div>
                <div class="card-body">
                    <table>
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
                                <td class="order-id">#ORD-001</td>
                                <td class="customer-name">Ana Reyes</td>
                                <td class="amount">₱2,450</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td class="order-id">#ORD-002</td>
                                <td class="customer-name">Maria Santos</td>
                                <td class="amount">₱1,890</td>
                                <td><span class="status completed">Completed</span></td>
                            </tr>
                            <tr>
                                <td class="order-id">#ORD-003</td>
                                <td class="customer-name">Jasmine Cruz</td>
                                <td class="amount">₱3,120</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td class="order-id">#ORD-004</td>
                                <td class="customer-name">Lisa Tan</td>
                                <td class="amount">₱1,560</td>
                                <td><span class="status completed">Completed</span></td>
                            </tr>
                            <tr>
                                <td class="order-id">#ORD-005</td>
                                <td class="customer-name">Emma White</td>
                                <td class="amount">₱2,780</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- LOW STOCK ALERT -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Low Stock Alert</div>
                    <a href="#" class="view-all-link">View All →</a>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="product-name">Velvet Matte Lip</td>
                                <td><span class="category-badge">Lips</span></td>
                                <td class="stock-low">2 units</td>
                            </tr>
                            <tr>
                                <td class="product-name">HD Foundation</td>
                                <td><span class="category-badge">Face</span></td>
                                <td class="stock-low">1 unit</td>
                            </tr>
                            <tr>
                                <td class="product-name">Mascara Volume</td>
                                <td><span class="category-badge">Eyes</span></td>
                                <td class="stock-low">3 units</td>
                            </tr>
                            <tr>
                                <td class="product-name">Rose Blush Set</td>
                                <td><span class="category-badge">Cheeks</span></td>
                                <td class="stock-low">0 units</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
