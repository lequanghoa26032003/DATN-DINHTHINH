<?php

namespace App\Http\Controllers;

use App\Events\MessagePosted;
use App\Models\Course;
use App\Models\Message;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Response;
use Pusher\Pusher;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    private $pusher;

    public function __construct()
    {
        $config = Config::get('broadcasting.connections.pusher');

        $options = [
            'cluster' => $config['options']['cluster'],
            'encrypted' => $config['options']['encrypted']
        ];

        $this->pusher = new Pusher(
            $config['key'],
            $config['secret'],
            $config['app_id'],
            $options
        );
    }

    public function sendMessage(Request $request) {
        $userId = Auth::user()->id;

        $message = new Message();
        $message->room = $request->room;
        $message->sender = Auth::user()->id;
        $message->content = $request->content;
        $message->save();

        $sendData = Message::where('id', $message->id)->with(['sender' => function ($query) {
            $query->select('id', 'username');
        }])->first();

        $this->pusher->trigger($request->channel, $request->event, $sendData);
    }

    public function authorizeUser(Request $request) {
        if (!Auth::check()) {
            return new Response('Forbidden', 403);
        }

        $presenceData = ['name' => Auth::user()->username];
        echo $this->pusher->presence_auth(
            $request->input('channel_name'), 
            $request->input('socket_id'),
            Auth::user()->id,
            $presenceData
        );
    }

    public function groupChat(Request $request)
    {
        $arrCourse = DB::table('course_user')->where('user_id', Auth::user()->id)->where('confirm', true)->pluck('course_id');
        $getCourse = Course::whereIn('id', $arrCourse)->get();

        foreach ($getCourse as $item) {
            if ($item->avatar) {
                $item->avatar = '/storage/images/course/' . $item->avatar;
            }
        }

        return $getCourse;
    }

    public function index(Request $request)
    {   
        $messages = Message::where('room', $request->room)->with(['sender' => function ($query) {
            $query->select('id', 'username');
        }])->paginate(50);

        return $messages;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $message = new Message();
        $message->room = $request->input('room', 2);
        $message->sender = Auth::user()->id;
        $message->content = $request->input('content', $request->content);
        $message->save();
        broadcast(new MessagePosted($message));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user_id = Auth::user()->id;
        $message = Message::findOrFail($request->id);

        // Kiểm tra ownership: chỉ cho phép sửa tin nhắn của chính mình
        if ($message->sender != $user_id) {
            return statusResponse(403, 'Bạn không có quyền sửa tin nhắn này!');
        }

        $message->content = $request->content;
        $message->save();
        
        return statusResponse(200, 'Cập nhật thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user_id = Auth::user()->id;
        $message = Message::findOrFail($id);

        // Kiểm tra ownership: chỉ cho phép xóa tin nhắn của chính mình
        if ($message->sender != $user_id) {
            return statusResponse(403, 'Bạn không có quyền xóa tin nhắn này!');
        }

        Message::destroy($id);

        return statusResponse(200, 'Xóa thành công!');
    }
}
