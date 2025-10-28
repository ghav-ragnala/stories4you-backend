<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Event;
use App\Models\Book;
use App\Models\PopularBook;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::all();
        $events = Event::all();
        $books = Book::all();
        $popularBooks = PopularBook::all();

        return response()->json([
            'sliders' => $sliders,
            'events' => $events,
            'books' => $books,
            'popularBooks' => $popularBooks,
        ]);
    }

    public function eventDetail($id)
    {
        $event = Event::find($id);
        if(!$event){
            return response()->json(['message'=>'Event tidak ditemukan'], 404);
        }
        return response()->json($event);
    }
}
