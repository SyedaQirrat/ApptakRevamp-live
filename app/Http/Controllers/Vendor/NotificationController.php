<?php

namespace App\Http\Controllers\Vendor;
use App\Http\Controllers\Controller;
use Auth;

class NotificationController extends Controller
{
    public function index() {
        $notifications = auth()->user()->notifications()->paginate(15);
        auth()->user()->unreadNotifications->markAsRead();
        
        return view('seller_vendor.notification.index', compact('notifications'));
    }
}
