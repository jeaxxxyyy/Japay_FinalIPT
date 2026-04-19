<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 30px;
        }
        .greeting {
            margin-bottom: 30px;
        }
        .greeting h2 {
            color: #667eea;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .greeting p {
            color: #666;
            margin-bottom: 10px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        .info-box {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #667eea;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            color: #666;
        }
        .info-label {
            font-weight: 600;
            color: #333;
        }
        .info-value {
            text-align: right;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid #ddd;
        }
        table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
        }
        table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #666;
        }
        table tr:hover {
            background-color: #f8f9fa;
        }
        .amount {
            font-weight: 600;
            color: #667eea;
            text-align: right;
        }
        .total-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        .total-amount {
            color: #667eea;
            font-size: 18px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #eee;
        }
        .footer p {
            margin-bottom: 8px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-completed {
            background-color: #d4edda;
            color: #155724;
        }
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Statement of Account</h1>
            <p>Billing Period: {{ $soa->billing_period }}</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Greeting -->
            <div class="greeting">
                <h2>Hello, {{ $user->name }}!</h2>
                <p>Please find your statement of account for <strong>{{ $soa->billing_period }}</strong> below.</p>
            </div>

            <!-- Account Information -->
            <div class="section">
                <div class="section-title">Account Information</div>
                <div class="info-box">
                    <div class="info-row">
                        <span class="info-label">Customer Name:</span>
                        <span class="info-value">{{ $user->name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Billing Period:</span>
                        <span class="info-value">{{ $soa->billing_period }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Statement Date:</span>
                        <span class="info-value">{{ now()->format('F d, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Orders/Transactions -->
            <div class="section">
                <div class="section-title">Transactions</div>
                @if($orders->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Product</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="amount">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->product_name }}</td>
                                    <td>{{ $order->ordered_at?->format('M d, Y') ?? 'N/A' }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $order->status }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="amount">₱{{ number_format($order->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style="text-align: center; color: #999; padding: 20px;">No transactions for this period.</p>
                @endif
            </div>

            <!-- Total Amount -->
            <div class="total-section">
                <div class="total-row">
                    <span>Total Amount Due:</span>
                    <span class="total-amount">₱{{ number_format($soa->total_amount, 2) }}</span>
                </div>
                <p style="text-align: center; color: #999; margin-top: 10px; font-size: 12px;">
                    Please review the details above for accuracy.
                </p>
            </div>

            <!-- Message -->
            <div class="section">
                <p style="color: #666; line-height: 1.8;">
                    Thank you for your business! If you have any questions regarding this statement or need any clarifications,
                    please don't hesitate to contact our customer service team.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; {{ now()->year }} Cosmetic. All rights reserved.</p>
            <p>This is an automated message. Please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>
