<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meet;
use App\Http\Requests\StoreMeetRequest;
use App\Http\Requests\UpdateMeetRequest;
use App\Http\Resources\MeetResource;

class MeetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Meet::with('room')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMeetRequest $request)
    {
        
        Meet::create($request->validated());

        return response()->json(['message' => 'Meet created successfully'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Meet $meet)
    {
        return new MeetResource($meet);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMeetRequest $request, Meet $meet)
    {
        $meet->update($request->validated());
        return new MeetResource($meet);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meet $meet)
    {
        $meet->delete();
        return response()->json(['message' => 'Meet deleted successfully']);
    }
}
