<?php

namespace App\Http\Controllers\API;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EventsController extends Controller
{

    public function index()
    {
        $events = Event::where('is_disabled', false)->get();
        foreach($events as $event){
            $event['image_url'] = optional($event->preview)->getUrl('index');
            $event['article_url'] = $event->article_link;
            $event['house_url'] = $event->house_link;
            $event['custom_link'] = $event->custom_link;
            $event['is_show_button'] = $event->is_show_button;
            
            

            unset($event->preview);
        }
        
        
        $groupedEvents = $events->groupBy(function($event) {
            return $event->date->format('d-m-Y');
        });
        
        return response()->json([
            'data' => $groupedEvents,
            'meta' => [
                'total' => $events->count(),
                'groups' => $groupedEvents->keys()
            ]
        ]);
    }


    public function show(Event $event)
    {
        return response()->json($event);
    }

}
