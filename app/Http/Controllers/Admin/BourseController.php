<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerBourseRequest;
use App\Models\Bourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BourseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (!Auth::user()->hasPermission("admin","read")){

            abort(403);
        }
        
        $all_bourses = Bourse::all();

        return view("admin.bourse.index-bourse", compact("all_bourses"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->hasPermission("bourses","create")){

            abort(403);
        }

        $bourse = new Bourse();

        return view("admin.bourse.create-bourse", compact("bourse"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerBourseRequest $request)
    {
        //

        if (!Auth::user()->hasPermission("bourses","create")){

            abort(403);
        }

        $bourse = Bourse::create($request->except(
            ["_token","_method"]));
        return redirect()->route("bourse.create")->with(["message"=>"Bourse bien enregistrée..."]);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bourse  $bourse
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!Auth::user()->hasPermission("bourses","read")){

            abort(403);
        }

        $bourse = Bourse::find($id);


        return view("admin.bourses.visualiser-bourse", compact("bourse"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bourse  $bourse
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->hasPermission("bourses","edit")){

            abort(403);
        }

        $bourse = Bourse::findOrFail($id);

        return view("admin.bourse.create-bourse", compact("bourse"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Bourse  $bourse
     * @return \Illuminate\Http\Response
     */
    public function update(EnregistrerBourseRequest $request, $id)
    {
        if (!Auth::user()->hasPermission("bourses","edit")){

            abort(403);
        }

        $bourse = Bourse::find($id);

        if($bourse){

            $bourse->update($request->all());
            return redirect()->route("bourse.create")->with(["message"=>"Bourse bien mise à jour..."]);

        }

        return redirect()->route("bourse.create")->with(["message"=>"La mise à jour n'a pas marché..."]);


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bourse  $bourse
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bourse $bourse)
    {
        //
    }
}
