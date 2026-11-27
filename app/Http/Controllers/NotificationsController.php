<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Support\NotificationPresenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Stranica sa svim obaveštenjima */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';

        $query = $filter === 'unread' ? $user->unreadNotifications() : $user->notifications();
        $page = $query->paginate(20)->withQueryString();

        return view('notifications.index', [
            'items' => NotificationPresenter::presentMany($page->getCollection()),
            'page' => $page,
            'filter' => $filter,
            'unreadCount' => $user->unreadNotifications()->count(),
            'totalCount' => $user->notifications()->count(),
            'wishlists' => Wishlist::where('user_id', $user->id)->withCount('products')->get(),
        ]);
    }

    /** Otvori obaveštenje: označi ga kao pročitano i idi na odgovarajuću stranicu */
    public function open($id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->first();
        if (!$notification) {
            return redirect()->route('notifications.index');
        }

        $notification->markAsRead();
        $presented = NotificationPresenter::presentMany([$notification])[0];

        return redirect(NotificationPresenter::safeUrl($presented['url']) ?: '/');
    }

    /** Broj nepročitanih i poslednja obaveštenja (za meni u headeru) */
    public function summary()
    {
        $user = Auth::user();

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'messages_unread' => $user->unreadConversationsCount(),
            'items' => NotificationPresenter::presentMany($user->notifications()->take(8)->get()),
        ]);
    }

    public function markAllRead(Request $request)
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['unread' => 0]);
        }
        toast('Sva obaveštenja su označena kao pročitana.', 'success');

        return back();
    }

    public function markRead(Request $request, $id)
    {
        Auth::user()->notifications()->where('id', $id)->update(['read_at' => now()]);

        return $request->expectsJson()
            ? response()->json(['unread' => Auth::user()->unreadNotifications()->count()])
            : back();
    }

    public function destroy(Request $request, $id)
    {
        Auth::user()->notifications()->where('id', $id)->delete();

        return $request->expectsJson()
            ? response()->json(['unread' => Auth::user()->unreadNotifications()->count()])
            : back();
    }

    /** Obriši sva pročitana obaveštenja */
    public function destroyRead()
    {
        Auth::user()->readNotifications()->delete();
        toast('Pročitana obaveštenja su obrisana.', 'success');

        return back();
    }
}
