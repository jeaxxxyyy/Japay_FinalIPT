<?php

namespace App\Http\Controllers;

use App\Jobs\SendStatementOfAccountJob;
use App\Models\StatementOfAccount;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class StatementOfAccountController extends Controller
{
    public function index(): Response
    {
        $billingPeriod = request('period', now()->format('F Y'));

        return Inertia::render('SOA/Index', [
            'title' => 'Statement of Account',
            'users' => $this->buildSoaUsers($billingPeriod),
            'billingPeriod' => $billingPeriod,
        ]);
    }

    public function show(StatementOfAccount $soa): Response
    {
        $soa->load('user');
        $orders = $soa->orders()->get();

        return Inertia::render('SOA/Show', [
            'title' => 'SOA Preview',
            'soa' => [
                'id' => $soa->id,
                'user' => [
                    'id' => $soa->user->id,
                    'name' => $soa->user->name,
                    'email' => $soa->user->email,
                ],
                'billing_period' => $soa->billing_period,
                'total_amount' => (float) $soa->total_amount,
                'status' => $soa->status,
                'sent_at' => $soa->sent_at?->format('Y-m-d H:i'),
                'qr_code' => $soa->getQrCodeDataUri(),
            ],
            'orders' => $orders->map(fn ($order) => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'product_name' => $order->product_name,
                'amount' => (float) $order->amount,
                'status' => $order->status,
                'ordered_at' => $order->ordered_at?->format('Y-m-d'),
            ])->toArray(),
        ]);
    }

    public function send(StatementOfAccount $soa)
    {
        if ($soa->status === 'sent') {
            return $this->responseWithMessage(
                'This SOA has already been sent.',
                'message'
            );
        }

        SendStatementOfAccountJob::dispatch($soa->user, $soa);

        return $this->responseWithMessage('SOA email queued for sending.');
    }

    public function sendBulk()
    {
        $billingPeriod = request('period', now()->format('F Y'));
        $userIds = request('user_ids', []);

        if (empty($userIds)) {
            return back()->with('error', 'Please select at least one user.');
        }

        $delay = 0;

        foreach ($userIds as $userId) {
            $user = User::findOrFail($userId);

            $soa = StatementOfAccount::firstOrCreate(
                [
                    'user_id' => $userId,
                    'billing_period' => $billingPeriod,
                ],
                [
                    'total_amount' => $user->orders()
                        ->whereYear('created_at', now()->year)
                        ->whereMonth('created_at', now()->month)
                        ->sum('amount'),
                    'status' => 'draft',
                ]
            );

            SendStatementOfAccountJob::dispatch($user, $soa)
                ->delay(now()->addSeconds($delay));

            $delay += 5;
        }

        return back()->with(
            'message',
            'Queued ' . count($userIds) . ' SOA emails with 5-second intervals.'
        );
    }

    public function indexHtml()
    {
        $billingPeriod = request('period', now()->format('F Y'));
        $users = $this->buildSoaUsers($billingPeriod);

        return view('soa', [
            'users' => $users,
            'billingPeriod' => $billingPeriod,
            'usersJson' => json_encode(['props' => ['users' => $users]]),
        ]);
    }

    public function pdf(StatementOfAccount $soa)
    {
        $soa->load('user');
        $orders = $soa->orders()->get();

        $html = view('soa-pdf', [
            'soa' => $soa,
            'user' => $soa->user,
            'orders' => $orders,
            'billingPeriod' => $soa->billing_period,
        ])->render();

        $pdf = \PDF::loadHTML($html);
        $filename = 'SOA_' .
            str_replace(' ', '_', $soa->user->name) .
            '_' .
            str_replace(' ', '_', $soa->billing_period) .
            '.pdf';

        if (request('download') == 1) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    public function printAll()
    {
        $billingPeriod = request('period', now()->format('F Y'));
        $users = collect($this->buildSoaUsers($billingPeriod))->map(function ($user) {
            return [
                ...$user,
                'soa' => $user['soa_id']
                    ? StatementOfAccount::find($user['soa_id'])
                    : null,
            ];
        });

        $html = view('soa-print-all', [
            'users' => $users,
            'billingPeriod' => $billingPeriod,
        ])->render();

        $pdf = \PDF::loadHTML($html)->setPaper('a4', 'portrait');
        $filename = 'SOAs_' . str_replace(' ', '_', $billingPeriod) . '.pdf';

        return $pdf->download($filename);
    }

    public function updateStatus(StatementOfAccount $soa)
    {
        $validated = request()->validate([
            'status' => 'required|in:draft,sent,approved,rejected,paid',
        ]);

        $payload = ['status' => $validated['status']];

        if ($validated['status'] === 'sent' && !$soa->sent_at) {
            $payload['sent_at'] = now();
        }

        $soa->update($payload);

        return $this->responseWithMessage(
            "SOA status updated to {$validated['status']}"
        );
    }

    public function update(StatementOfAccount $soa)
    {
        $validated = request()->validate([
            'total_amount' => 'required|numeric|min:0',
            'billing_period' => 'required|string|max:255',
        ]);

        $soa->update($validated);

        return $this->responseWithMessage('SOA updated successfully.');
    }

    public function destroy(StatementOfAccount $soa)
    {
        $soaId = $soa->id;
        $soa->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'message' => "SOA #{$soaId} deleted successfully.",
            ]);
        }

        return redirect()
            ->route('soa.index')
            ->with('message', "SOA #{$soaId} deleted successfully.");
    }

    public function create(): Response
    {
        return Inertia::render('SOA/Create', [
            'title' => 'Create SOA',
            'users' => User::query()
                ->orderBy('name')
                ->get(['id', 'name', 'email']),
            'billingPeriod' => now()->format('F Y'),
        ]);
    }

    public function store()
    {
        $validated = request()->validate([
            'user_id' => 'required|exists:users,id',
            'billing_period' => 'required|string|max:255',
            'total_amount' => 'required|numeric|min:0',
        ]);

        $soa = StatementOfAccount::create([
            ...$validated,
            'status' => 'draft',
        ]);

        return redirect()
            ->route('soa.show', $soa)
            ->with('message', 'SOA created successfully.');
    }

    private function buildSoaUsers(string $billingPeriod): array
    {
        return User::with(['orders' => function ($query) {
            $query
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->latest('ordered_at');
        }])
            ->orderBy('name')
            ->get()
            ->map(function ($user) use ($billingPeriod) {
                $orders = $user->orders;
                $totalAmount = (float) $orders->sum('amount');

                $soa = StatementOfAccount::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'billing_period' => $billingPeriod,
                    ],
                    [
                        'total_amount' => $totalAmount,
                        'status' => 'draft',
                    ]
                );

                if ($soa->total_amount != $totalAmount && $totalAmount > 0) {
                    $soa->update(['total_amount' => $totalAmount]);
                }

                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'orders' => $orders->map(fn ($order) => [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'product_name' => $order->product_name,
                        'amount' => (float) $order->amount,
                        'status' => ucfirst($order->status),
                        'ordered_at' => $order->ordered_at?->format('Y-m-d'),
                    ])->toArray(),
                    'total_amount' => $totalAmount,
                    'soa_id' => $totalAmount > 0 ? $soa->id : null,
                    'soa_status' => $soa->status,
                    'soa_sent_at' => $soa->sent_at?->format('Y-m-d H:i'),
                ];
            })
            ->filter(fn ($user) => count($user['orders']) > 0)
            ->values()
            ->toArray();
    }

    private function responseWithMessage(string $message, string $key = 'message')
    {
        if (request()->expectsJson()) {
            return response()->json([$key => $message]);
        }

        return back()->with($key, $message);
    }
}
