<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $like = new Like();
        $like->user_id = Auth::id();
        $like->exhibit_id = $request->exhibit_id;
        $like->count += 1;
        $like->save();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(Like $like)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Like $like)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Like $like)
    {
        $like->user_id = Auth::id();
        $like->exhibit_id = $request->exhibit_id;

        $exhitingLike = Like::where('exhibit_id', $request->exhibit_id)
            ->where('user_id', Auth::id())
            ->first();

        if($exhitingLike){
            $exhitingLike->delete();
            return redirect()->back();
        } else {
            $like->count = 1;
            $like->save();
            return redirect()->back();
        }

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Like $like)
    {
        //
    }
}
