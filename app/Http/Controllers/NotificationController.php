<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    //
    public function index(){
        $notifications=Auth::user()->notifications;
        return view('layouts.notification.index',compact('notifications'));
    }

    public function destroy($id){
        $notification=Notification::findOrFail($id);
        $notification->delete();
        return redirect()->route('notification.index');
    }
}
