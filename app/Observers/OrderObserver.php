<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        $this->logAudit('created', $order, null, $order->toArray());
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        $changes = $order->getChanges();
        $original = array_intersect_key($order->getOriginal(), $changes);

        $this->logAudit('updated', $order, $original, $changes);
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        $this->logAudit('deleted', $order, $order->toArray(), null);
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        $this->logAudit('restored', $order, null, $order->toArray());
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        $this->logAudit('deleted', $order, $order->toArray(), null);
    }

    /**
     * Log the audit entry.
     */
    private function logAudit(string $action, Order $model, ?array $oldValues, ?array $newValues): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'model' => Order::class,
            'model_id' => $model->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
