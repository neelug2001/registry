<?php
namespace App\Observers;

use App\Models\User;
use App\Models\AuditLog;

class ModelAuditObserver
{
       public function updated(User $user)
    {
        $changes = $user->getChanges(); 

        AuditLog::create([
            'user_id' => auth()->id(), 
            'action' => 'update',
            'table_name' => 'users',
            'record_id' => $user->id,
            'previous_values' => json_encode($user->getOriginal()), 
        ]);
    }

       public function deleted(User $user)
    {
         AuditLog::create([
            'user_id' => auth()->id(), 
            'action' => 'delete',
            'table_name' => 'users',
            'record_id' => $user->id,
            'previous_values' => json_encode($user->getOriginal()), 
        ]);
    }
}
