<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $this->logAudit('created', $user, null, $user->toArray());
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        $changes = $user->getChanges();
        // Filter out password and sensitive fields
        $changes = array_filter($changes, function ($key) {
            return !in_array($key, ['password', 'remember_token']);
        }, ARRAY_FILTER_USE_KEY);

        if (!empty($changes)) {
            $original = array_intersect_key($user->getOriginal(), $changes);
            $this->logAudit('updated', $user, $original, $changes);
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $this->logAudit('deleted', $user, $user->toArray(), null);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        $this->logAudit('restored', $user, null, $user->toArray());
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        $this->logAudit('deleted', $user, $user->toArray(), null);
    }

    /**
     * Log the audit entry.
     */
    private function logAudit(string $action, User $model, ?array $oldValues, ?array $newValues): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'model' => User::class,
            'model_id' => $model->id,
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
