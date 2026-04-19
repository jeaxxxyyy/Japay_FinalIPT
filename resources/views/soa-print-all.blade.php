<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Statements of Account</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; color: #2c2c2c; line-height: 1.6; }
        .page { page-break-after: always; padding: 40px; }
        .header { background: linear-gradient(135deg, #8a3f55 0%, #c2748a 100%); color: #fff; padding: 30px; text-align: center; border-radius: 10px; margin-bottom: 30px; }
        .brand { font-size: 24px; font-weight: bold; letter-spacing: 2px; margin-bottom: 5px; }
        .tagline { font-size: 11px; letter-spacing: 1px; opacity: 0.8; }
        .doctitle { margin-top: 12px; font-size: 15px; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 10px; }
        .meta-section { display: flex; justify-content: space-between; margin-bottom: 25px; padding: 20px 0; border-bottom: 1px solid #ddd; }
        .meta-col { }
        .meta-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #7a6f6a; margin-bottom: 3px; }
        .meta-value { font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        .section-title { font-size: 13px; color: #8a3f55; border-bottom: 2px solid #f4dde4; padding-bottom: 5px; margin: 20px 0 15px 0; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #faf8f6; padding: 10px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #7a6f6a; border-bottom: 1px solid #ddd; }
        td { padding: 10px; border-bottom: 1px solid #f0f0f0; font-size: 12px; }
        .amount { text-align: right; color: #8a3f55; font-weight: bold; }
        .summary { background: linear-gradient(135deg, #fdf6f0, #f4dde4); border: 1px solid #f0d0da; padding: 15px; margin: 20px 0; border-radius: 8px; }
        .sum-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 5px; }
        .sum-row.total { border-top: 1px solid #e0b8c4; padding-top: 8px; margin-top: 5px; font-size: 14px; font-weight: bold; color: #8a3f55; }
        .footer { background: #2c2c2c; color: #aaa; padding: 20px; text-align: center; margin-top: 30px; border-radius: 8px; }
        .footer-brand { font-size: 16px; color: #c2748a; font-weight: bold; margin-bottom: 5px; }
        .footer p { font-size: 10px; line-height: 1.6; }
        .note { background: #fff3cd; border-left: 4px solid #c2748a; padding: 10px; margin: 20px 0; font-size: 11px; color: #666; border-radius: 0 4px 4px 0; }
    </style>
</head>
<body>
    @foreach($users as $user)
    @if($user['soa'])
    <div class="page">
        <div class="header">
            <div class="brand">✦ GLAMOUR</div>
            <div class="tagline">COSMETICS & BEAUTY</div>
            <div class="doctitle">STATEMENT OF ACCOUNT</div>
        </div>

        <div class="meta-section">
            <div class="meta-col">
                <div class="meta-label">Bill To</div>
                <div class="meta-value">{{ $user['name'] }}</div>
                <div style="font-size: 11px; color: #7a6f6a;">{{ $user['email'] }}</div>
            </div>
            <div class="meta-col" style="text-align: right;">
                <div class="meta-label">Period</div>
                <div class="meta-value">{{ $billingPeriod }}</div>
                <div style="font-size: 11px; color: #7a6f6a;">{{ now()->format('M d, Y') }}</div>
            </div>
        </div>

        <div class="section-title">Orders & Transactions</div>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Date</th>
                    <th class="amount">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user['orders'] as $order)
                <tr>
                    <td>{{ $order['product_name'] }}</td>
                    <td>{{ $order['ordered_at'] }}</td>
                    <td class="amount">₱{{ number_format($order['amount'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="sum-row">
                <span>Subtotal</span>
                <span>₱{{ number_format($user['total_amount'], 2) }}</span>
            </div>
            <div class="sum-row">
                <span>Tax (0%)</span>
                <span>₱0.00</span>
            </div>
            <div class="sum-row total">
                <span>TOTAL DUE</span>
                <span>₱{{ number_format($user['total_amount'], 2) }}</span>
            </div>
        </div>

        <div class="note">
            <strong>Payment Terms:</strong> Due within 30 days. Thank you for your business!
        </div>

        <div class="footer">
            <div class="footer-brand">✦ GLAMOUR</div>
            <p>
                Cosmetics & Beauty Supplies<br>
                customer@glamour.com | +63 (0) 2 123-4567<br>
                © 2026 All rights reserved
            </p>
        </div>
    </div>
    @endif
    @endforeach
</body>
</html>
