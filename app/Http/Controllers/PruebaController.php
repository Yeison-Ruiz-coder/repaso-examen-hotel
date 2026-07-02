<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class PruebaController extends Controller
{
        public function index()
    {
        return Room::query()
            ->included()
            ->filter()
            ->sort()
            ->getOrPaginate();
    }

    public function show(Room $room)
    {
        if (request('included')) {
            $room->load(...explode(',', request('included')));
        }
        return response()->json($room);
    }
}
