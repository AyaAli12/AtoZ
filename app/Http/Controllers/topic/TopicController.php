<?php

namespace App\Http\Controllers\topic;

use App\Http\Controllers\Controller;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;

class TopicController extends Controller
{


    public function index(){
        $topics = Topic::with('rooms')->withCount('rooms')->get();
        return view('topics.topics',compact('topics'));

    }

    public function rooms($id){
$rooms=Topic::with('rooms')->where('id',$id)->get();
foreach ($rooms as $room) {
    $user = User::find($room->user_id);
    $room['user_name'] = $user->name;
    $results[] = ($room);
    $rooms = RoomResource::collection($results);
}
return view('',compact('rooms'));
    }
}
