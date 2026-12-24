<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class NotificationBell extends Component
{
    public int $unreadCount = 0;

    /**
     * @var Collection<int, mixed>
     */
    public Collection $items;

    public function __construct()
    {
        $this->items = collect();

        $user = Auth::user();
        if (! $user) {
            return;
        }

        try {
            $this->unreadCount = $user->appNotifications()->unread()->count();
            $this->items = $user->appNotifications()->latest()->take(6)->get();
        } catch (QueryException) {
            $this->unreadCount = 0;
            $this->items = collect();
        }
    }

    public function render(): View
    {
        return view('components.notification-bell');
    }
}
