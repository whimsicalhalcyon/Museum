<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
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
        $request->validate([
            'description' => 'required',
        ],
            [
                'required' => ' Поле обязательно для заполнения'
            ]
        );

        $report = new Report();
        $report->user_id = Auth::id();
        $report->exhibit_id = $request->exhibit_id;
        $report->description = $request -> description;

        $report->save();
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $reports = Report::all();
        $exhibits = Exhibit::all();
        return view('courator.report', [ 'reports' => $reports, 'exhibits' => $exhibits ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Report $report)
    {
        $report->delete();
        return redirect()->route('courator.report');
    }
}
