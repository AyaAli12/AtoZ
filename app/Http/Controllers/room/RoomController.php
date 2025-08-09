<?php

namespace App\Http\Controllers\room;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\get;

class RoomController extends Controller
{
    
    public function index(){
        if(isset($_GET['topic_id'])){
            $rooms=Room::where('topic_id',$_GET['topic_id'])->get();
            foreach ($rooms as $room) {
                $user = User::find($room->user_id);
                $room['user_name'] = $user->name;
                $results[] = ($room);
                $rooms = RoomResource::collection($results);}
        }
        elseif(isset($_GET['name'])){
        $rooms=$this->search($_GET['name']);
        foreach ($rooms as $room) {
         $user = User::find($room->user_id);
          $room['user_name'] = $user->name;
          $results[] = ($room);
          $rooms = RoomResource::collection($results);}

        } else{
            $rooms = Room::all();
            foreach ($rooms as $room) {
                $user = User::find($room->user_id);
                $room['user_name'] = $user->name;
                $results[] = ($room);
                $rooms = RoomResource::collection($results);
        }}
        $room_count=count($rooms);
        $topics = Topic::with('rooms')->withCount('rooms')->take(5)->get();
        $topic_count=count(Topic::all());

        return view('index',compact('rooms','room_count','topics','topic_count'));
    }

public function search($name){
    $rooms=Room::where('name', 'like', "%$name%")->get();
    return $rooms;
}


public function show($id){
$room=Room::with('user','topic')->where('id',$id)->first();
return view('rooms.room',compact('room'));

}


public function create(){
    $topics=Topic::all();
    return view('rooms.create-room',compact('topics'));
}

    public function store(RoomRequest $request){
        $user=User::find(Auth::id());
        $topic=Topic::where('name',$request->topic)->first();
        if($user){
        $user->rooms()->create([
            'name'=>$request->name,
            'description'=>$request->description,
            'topic_id'=>$topic->id
        ]);
        return to_route('index');}
        else{
            return to_route('login');
        }
    }

public function edit($id){
    $room=Room::with('user','topic')->where('id',$id)->first();
    return view('rooms.edit_room',compact('room'));
}

    public function update(RoomRequest $request,$id){
        $room=Room::find($id);
        if($room){
            if(Auth::id() == $room->user_id){
                $room->update([
                    'name'=>$request->name ?? $room->name,
                    'description'=>$request->description ?? $room->description
                ]);
            return to_route('index');    
            }else{
                return to_route('index');
            }
        }
    }

public function remove($id){
    $room=Room::find($id);
    return view('rooms.remove',compact('room'));
}

    public function destroy($id){
        $room=Room::find($id);
        if($room){
            if(Auth::id() == $room->user_id){
                $room->delete($id);
            return to_route('index');    
            }
        }
    }
}
