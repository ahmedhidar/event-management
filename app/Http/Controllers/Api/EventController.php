<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EventResource;
use App\Http\Traits\CanLoadRelationShips;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    use CanLoadRelationShips;
    private $relations = ['user','attendees','attendees.user'];
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
        $this->middleware('throttle:60,1')->only(['store','update','destroy']);
        $this->authorizeResource(Event::class,'event');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = $this->loadRelationships(Event::query());

        return EventResource::collection(
            $query->latest()->paginate()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     
        $event = Event::create([   
            ... $request->validate([
            'name' => 'required|string|max:255',
            'description' =>'required|string',
            'start_time'=>'required|date',
           'end_time'=>'required|date|after:start_date',
        ]),
    'user_id'=>$request->user()->id
    ]);
    return new EventResource($this->loadRelationships($event));
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return new EventResource($this->loadRelationships($event));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        // if(Gate::denies('update-event',$event)){
        //     abort(403,"you are not authrized");
        // }
        // $this->authorize('update-event',$event);
        $event->update($request->validate([
            'name' => 'sometimes|string|max:255',
            'description' =>'sometimes|string',
            'start_time'=>'sometimes|date',
           'end_time'=>'sometimes|date|after:start_date',
        ]));
       
    return new EventResource($this->loadRelationships($event));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return response(status: 204);
    }
}
