<?php

namespace App\Filament\Notifications;

use Filament\Notifications\Notification;
use App\Models\User;

class ChurchNotification
{
    public static function sendTo($role, $title, $message)
    {
        $users = User::where('role', $role)->get();

        foreach ($users as $user) {
            Notification::make()
                ->title($title)
                ->body($message)
                ->success()
                ->sendToDatabase($user);
        }
    }
}
