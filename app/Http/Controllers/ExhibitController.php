<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use App\Models\Image;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExhibitController extends Controller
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
        $path = '';
        $exhibit = new Exhibit();
        $exhibit->user_id = Auth::id();
        $exhibit->title = $request->title;
        $exhibit->type = $request->type;
        $exhibit->date = $request->date;
        $exhibit->story = $request->story;
        $exhibit->mood = $request -> mood;
        if($request->file('sound')) {
            $path = $request->file('sound')->store('sounds', 'public');
        }
        $exhibit->sound = '/storage/'.$path;

        if($request->file('sound') == null) {
            $exhibit->sound = null;
        }
        $exhibit->save();

        if($request->file('images')) {
            foreach ($request->file('images') as $image) {

                if ($image) {
                    $path = $image->store('exhibits', 'public');

                    Image::create([
                        'exhibit_id' => $exhibit->id,
                        'url' => $path,
                    ]);
                }
            }
        }

        $exhibit->save();
        return redirect()->route('user.profile');

    }

    public function deleteCourator(Exhibit $exhibit){
        $exhibit->delete();
        return redirect()->route('panel');
    }
    /**
     * Display the specified resource.
     */
    public function show(Exhibit $exhibit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exhibit $exhibit)
    {
        $exhibit->published = !$exhibit->published;
        $exhibit->update();
        return redirect()->route('panel');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Exhibit $exhibit)
    {
        $exhibit->title = $request->title;
        $exhibit->type = $request->type;
        $exhibit->date = $request->date;
        $exhibit->story = $request->story;
        $exhibit->mood = $request -> mood;
        $exhibit->update();
        return redirect()->route('user.profile');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exhibit $exhibit)
    {
        $exhibit -> delete();
        return redirect()->back();
    }

    public function couratorSorted(Request $request)
    {
        $query = Exhibit::query();
        $users = User::all();

        if($request->type) {
            $query = $query->where('type', $request->type);
        }

        if($request->mood) {
            $query->where('mood', $request->mood);
        }

        if ($request -> user_id) {
            $query -> where('user_id', $request->user_id);
        }
        $exhibits = $query->paginate()->appends($request->query());
        return view('panel', ['exhibits' => $exhibits, 'users' => $users]);
    }
}
