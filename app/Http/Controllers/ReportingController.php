<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\StatementOfAccount;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ReportingController extends Controller
{
    public function index()
    {
        $soasByStatus = StatementOfAccount::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->status => ['total' => (int) $row->total]]);

        $ordersByMonth = Order::query()
            ->selectRaw("strftime('%Y-%m', created_at) as month")
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(amount) as total_amount')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return Inertia::render('Reporting/Dashboard', [
            'title' => 'Reporting Dashboard',
            'soasByStatus' => $soasByStatus,
            'ordersByMonth' => $ordersByMonth,
            'totalRevenue' => (float) Order::sum('amount'),
            'activeUsers' => User::whereHas('orders', function ($query) {
                $query->where('created_at', '>=', now()->subDays(30));
            })->count(),
            'recentAuditLogs' => AuditLog::with('user')
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    public function soaReport()
    {
        $soasByUser = StatementOfAccount::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent")
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved")
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid")
            ->with('user:id,name,email')
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->get();

        $statusTrends = StatementOfAccount::query()
            ->selectRaw("strftime('%Y-%m', created_at) as month")
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month', 'status')
            ->orderBy('month')
            ->get();

        $avgTimeToPayment = StatementOfAccount::query()
            ->whereNotNull('sent_at')
            ->selectRaw('AVG(julianday(sent_at) - julianday(created_at)) as avg_days')
            ->value('avg_days');

        return Inertia::render('Reporting/SOAReport', [
            'title' => 'SOA Report',
            'soasByUser' => $soasByUser,
            'statusTrends' => $statusTrends,
            'avgTimeToPayment' => round((float) ($avgTimeToPayment ?? 0), 2),
        ]);
    }

    public function ordersReport()
    {
        $ordersByUser = Order::query()
            ->select('user_id')
            ->selectRaw('COUNT(*) as total_orders')
            ->selectRaw('SUM(amount) as total_amount')
            ->selectRaw('AVG(amount) as avg_amount')
            ->with('user:id,name,email')
            ->groupBy('user_id')
            ->orderByDesc('total_amount')
            ->get();

        $topProducts = Order::query()
            ->select('product_name')
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('COUNT(*) as total_qty')
            ->groupBy('product_name')
            ->orderByDesc('order_count')
            ->limit(10)
            ->get();

        $monthlyRevenue = Order::query()
            ->selectRaw("strftime('%Y-%m', created_at) as month")
            ->selectRaw('COUNT(*) as order_count')
            ->selectRaw('SUM(amount) as revenue')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return Inertia::render('Reporting/OrdersReport', [
            'title' => 'Orders Report',
            'ordersByUser' => $ordersByUser,
            'topProducts' => $topProducts,
            'monthlyRevenue' => $monthlyRevenue,
        ]);
    }

    public function auditReport()
    {
        return Inertia::render('Reporting/AuditReport', [
            'title' => 'Audit Report',
            'auditLogs' => AuditLog::with('user')->latest()->paginate(25),
            'auditSummary' => AuditLog::query()
                ->select('model', 'action')
                ->selectRaw('COUNT(*) as total')
                ->groupBy('model', 'action')
                ->orderBy('model')
                ->get(),
            'userActivity' => AuditLog::query()
                ->select('user_id')
                ->selectRaw('COUNT(*) as total_changes')
                ->with('user:id,name,email')
                ->groupBy('user_id')
                ->orderByDesc('total_changes')
                ->get(),
        ]);
    }

    public function exportPDF($reportType)
    {
        [$title, $headers, $rows] = $this->exportPayload($reportType);

        $pdf = \PDF::loadView('reports.export-table', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => Carbon::now()->format('F d, Y h:i A'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download(str($reportType)->slug() . '-report.pdf');
    }

    public function exportCSV($reportType)
    {
        [$title, $headers, $rows] = $this->exportPayload($reportType);

        $callback = function () use ($headers, $rows, $title) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [$title]);
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, str($reportType)->slug() . '-report.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    private function exportPayload(string $reportType): array
    {
        return match ($reportType) {
            'soa' => [
                'Statement of Account Report',
                ['Customer', 'Email', 'Billing Period', 'Status', 'Total Amount', 'Sent At'],
                StatementOfAccount::with('user')
                    ->latest()
                    ->get()
                    ->map(fn ($soa) => [
                        $soa->user?->name,
                        $soa->user?->email,
                        $soa->billing_period,
                        $soa->status,
                        number_format((float) $soa->total_amount, 2),
                        $soa->sent_at?->format('Y-m-d H:i') ?? 'Not sent',
                    ])
                    ->toArray(),
            ],
            'orders' => [
                'Orders Report',
                ['Order Number', 'Customer', 'Product', 'Amount', 'Status', 'Ordered At'],
                Order::with('user')
                    ->latest()
                    ->get()
                    ->map(fn ($order) => [
                        $order->order_number,
                        $order->user?->name,
                        $order->product_name,
                        number_format((float) $order->amount, 2),
                        $order->status,
                        $order->ordered_at?->format('Y-m-d') ?? 'N/A',
                    ])
                    ->toArray(),
            ],
            'audit' => [
                'Audit Log Report',
                ['Model', 'Action', 'User', 'IP Address', 'Created At'],
                AuditLog::with('user')
                    ->latest()
                    ->get()
                    ->map(fn ($log) => [
                        class_basename($log->model),
                        $log->action,
                        $log->user?->name ?? 'System',
                        $log->ip_address,
                        $log->created_at?->format('Y-m-d H:i'),
                    ])
                    ->toArray(),
            ],
            default => abort(404, 'Report type not found'),
        };
    }
}
