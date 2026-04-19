<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\StatementOfAccount;
use Illuminate\Support\Facades\Auth;

class StatementOfAccountObserver
{
    /**
     * Handle the StatementOfAccount "created" event.
     */
    public function created(StatementOfAccount $statementOfAccount): void
    {
        $this->logAudit('created', $statementOfAccount, null, $statementOfAccount->toArray());
    }

    /**
     * Handle the StatementOfAccount "updated" event.
     */
    public function updated(StatementOfAccount $statementOfAccount): void
    {
        $changes = $statementOfAccount->getChanges();
        $original = array_intersect_key($statementOfAccount->getOriginal(), $changes);

        $this->logAudit('updated', $statementOfAccount, $original, $changes);
    }

    /**
     * Handle the StatementOfAccount "deleted" event.
     */
    public function deleted(StatementOfAccount $statementOfAccount): void
    {
        $this->logAudit('deleted', $statementOfAccount, $statementOfAccount->toArray(), null);
    }

    /**
     * Handle the StatementOfAccount "restored" event.
     */
    public function restored(StatementOfAccount $statementOfAccount): void
    {
        $this->logAudit('restored', $statementOfAccount, null, $statementOfAccount->toArray());
    }

    /**
     * Handle the StatementOfAccount "force deleted" event.
     */
    public function forceDeleted(StatementOfAccount $statementOfAccount): void
    {
        $this->logAudit('deleted', $statementOfAccount, $statementOfAccount->toArray(), null);
    }

    /**
     * Log the audit entry.
     */
    private function logAudit(string $action, StatementOfAccount $model, ?array $oldValues, ?array $newValues): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'model' => StatementOfAccount::class,
            'model_id' => $model->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
