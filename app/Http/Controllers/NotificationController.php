<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'semua');
        if (! in_array($filter, ['semua', 'belum_dibaca'], true)) {
            $filter = 'semua';
        }

        $query = $user->appNotifications()->latest();
        if ($filter === 'belum_dibaca') {
            $query->unread();
        }

        $notifications = $query->paginate(15)->withQueryString();
        $unreadCount = $user->appNotifications()->unread()->count();

        $activeRole = $user->getActiveRole();
        $layout = $activeRole === 'admin' ? 'layouts.admin' : 'layouts.dashboard';

        return view('notifications.index', compact(
            'notifications',
            'unreadCount',
            'filter',
            'layout'
        ));
    }

    public function open(AppNotification $notification): RedirectResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pemberitahuan ini.');
        }

        $notification->markAsRead();

        if (filled($notification->action_url)) {
            return redirect()->to($notification->action_url);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllRead(): RedirectResponse
    {
        Auth::user()->appNotifications()->unread()->update(['read_at' => now()]);

        return back()->with('success', 'Seluruh pemberitahuan telah ditandai sudah dibaca.');
    }
}
