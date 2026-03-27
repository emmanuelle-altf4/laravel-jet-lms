<?php

namespace App\Http\ViewComposers;

use App\Models\Message;
use Illuminate\View\View;

class TeacherLayoutComposer
{
    public function compose(View $view)
    {
        if (auth()->check() && auth()->user()->isTeacher()) {
            try {
                $unreadCount = Message::where('receiver_id', auth()->id())
                    ->where('is_read', false)
                    ->count();
                $view->with('unreadMessageCount', $unreadCount);
            } catch (\Exception $e) {
                $view->with('unreadMessageCount', 0);
            }
        }
    }
}