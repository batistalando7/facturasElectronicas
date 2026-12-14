<?php

namespace App\Class;

use Illuminate\Database\Eloquent\Model;

class ActivityLog
{

    public function getChangedProperties(Model $model): array
    {
        $changes = $model->getChanges();

        unset(
            $changes['created_at'],
            $changes['updated_at'],
            $changes['password'],
            $changes['password_confirmation'],
            $changes['remember_token']
        );

        return $changes;
    }

    public function log(string $logName, $subject = null, string $description = '', ?array $properties = null)
    {
        $logger = activity($logName); // Usa o helper global, mais limpo

        if ($subject) {
            $logger->performedOn($subject);
        }

        if ($properties) {
            $logger->withProperties($properties);
        }

        // O Spatie resolve o causer (auth user) automaticamente aqui
        return $logger->log($description);
    }
}
