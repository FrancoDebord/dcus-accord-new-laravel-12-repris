<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Projets\ParticipantRequest;
use App\Models\Participants;
use Illuminate\Support\Facades\Auth;

class ParticipantsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (! Auth::user()->hasPermission('admin', 'read')) {
            abort(403);
        }

        $list_participant = Participants::all();

        return view('admin.participant.index-participant', compact('list_participant'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (! Auth::user()->can('create', [Participants::class, Participants::class])) {
            abort(403);
        }

        $participant = new Participants();

        return view('admin.participant.create-participant', compact('participant'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ParticipantRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ParticipantRequest $request)
    {
        Participants::create($request->validated());

        return redirect()->route('participant.create')->with('message', 'Participant bien enregistré...');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Participants  $participant
     * @return \Illuminate\Http\Response
     */
    public function show(Participants $participant)
    {
        if (! Auth::user()->hasPermission('participant', 'read')) {
            abort(403);
        }

        return view('admin.participant.show-participant', compact('participant'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Participants  $participant
     * @return \Illuminate\Http\Response
     */
    public function edit(Participants $participant)
    {
        if (! Auth::user()->can('update', $participant)) {
            abort(403);
        }

        return view('admin.participant.create-participant', compact('participant'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\Admin\Projets\ParticipantRequest  $request
     * @param  \App\Models\Participants  $participant
     * @return \Illuminate\Http\Response
     */
    public function update(ParticipantRequest $request, Participants $participant)
    {
        $participant->update($request->validated());

        return redirect()->route('participant.create')->with('message', 'Modification effectuée avec succès...');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Participants  $participant
     * @return \Illuminate\Http\Response
     */
    public function destroy(Participants $participant)
    {
        if (! Auth::user()->can('delete', $participant)) {
            abort(403);
        }

        $participant->delete();

        return response()->json(['code_erreur' => 0]);
    }
}
