<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Participants;
use Illuminate\Http\Request;
use App\Http\Requests\EnregistrerParticipantRequest;
use App\Http\Requests\ModifierParticipantRequest;
use Illuminate\Support\Facades\Auth;

class ParticipantsController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }

        $list_participant =  Participants::all();

        // dd($list_participant);
        return view("admin.participant.index-participant", compact("list_participant"));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("participant","create")){

            abort(403);
        }

        $participant = new Participants;
        return view("admin.participant.create-participant", compact("participant"));


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerParticipantRequest $request)
    {

        if (!Auth::user()->isAuthorized("participant","create")){

            abort(403);
        }


        $participant = Participants::create($request->all());


        return redirect()->route("participant.create")->with("message","Participant bien enregistré...");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Participants  $participants
     * @return \Illuminate\Http\Response
     */
    public function show( $id)
    {
        if (!Auth::user()->isAuthorized("participant","read")){

            abort(403);
        }


        $participant = Participants::find($id);

        return view("admin.participant.show-participant",compact("participant"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Participants  $participants
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->isAuthorized("participant","edit")){

            abort(403);
        }


       $participant = Participants::find($id);
        return view("admin.participant.create-participant", compact("participant"));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Participants  $participants
     * @return \Illuminate\Http\Response
     */
    public function update(ModifierParticipantRequest $request,$id)
    {

        if (!Auth::user()->isAuthorized("participant","edit")){

            abort(403);
        }

       $participant = Participants::find($id);
       $participant = $participant->update($request->all());
       return redirect()->route("participant.create")->with("message","Modification effectuée avec succès..");


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Participants  $participants
     * @return \Illuminate\Http\Response
     */
    public function destroy(Participants $participants)
    {
        //
    }
}
