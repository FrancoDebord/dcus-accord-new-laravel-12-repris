<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\EnregistrerActualiteRequest;
use App\Models\Actualite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActualiteController extends Controller
{

    function __construct(){

        $this->middleware("auth");
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        if (!Auth::user()->isAuthorized("admin","read")){

            abort(403);
        }


        $all_news =  Actualite::all();
        return view("admin.news.index-news", compact("all_news"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if (!Auth::user()->isAuthorized("actualite","create")){

            abort(403);
        }

        $actualite = new Actualite();

        return view("admin.news.create-news", compact("actualite"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EnregistrerActualiteRequest $request)
    {
        if (!Auth::user()->isAuthorized("actualite","create")){

            abort(403);
        }
        
        $files = $request->file('images') ?? [];


        $all_images_names = [];
        $compteur = 1;
        foreach($files as $file){

            $filename = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();

            
            $uuid = Str::uuid()->toString();
            $fileName = $uuid.'.'.$extension;

            $all_images_names[] = 'storage/assets/img/'.$fileName;

            $file->move(public_path('storage/assets/img'), $fileName);
        }


        $fichiers = $request->file('fichiers')??[];

        $all_fichiers_names = [];
        foreach($fichiers as $fichier){

            $filename = $fichier->getClientOriginalName();
            $extension = $fichier->getClientOriginalExtension();

            $uuid = Str::uuid()->toString();
            $fileName = $uuid.'.'.$extension  ;

            $all_fichiers_names[] = 'storage/files/news/fichiers/'.$fileName;

            $fichier->move(public_path('storage/files/news/fichiers'), $fileName);
        }


        $actualite = new Actualite();

        $actualite->titre_actualite = $request->titre_actualite;
        $actualite->contenu = $request->contenu;
        $actualite->slug = Str::slug($request->titre_actualite);
        $actualite->resume_actu = $request->resume_actu;
        $actualite->date_actu = $request->date_actu;
        $actualite->images = implode(",",$all_images_names);
        $actualite->fichiers = implode(",",$all_fichiers_names);
        $actualite->user_id = Auth::user()->id;
        
        $actualite->save();


        return redirect()->route("news.create")->with(["message"=>"Actualité bien enregistrée..."]);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Actualite  $actualite
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        if (!Auth::user()->isAuthorized("actualite","read")){

            abort(403);
        }

        $actualite = Actualite::find($id);


        return view("admin.news.visualiser-news", compact("actualite"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Actualite  $actualite
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (!Auth::user()->isAuthorized("actualite","edit")){

            abort(403);
        }

        $actualite = Actualite::find($id);
        return view("admin.news.create-news", compact("actualite"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Actualite  $actualite
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id )
    {
        if (!Auth::user()->isAuthorized("actualite","edit")){

            abort(403);
        }

        $actualite = Actualite::find($id);

        $files = $request->file('images') ??  [];


        $all_images_names = [];
        foreach($files as $file){

            $filename = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();

            $fileName = time().'-'.$filename.'.'.$extension  ;

            $all_images_names[] = 'storage/assets/img/'.$fileName;

            // $file->move(public_path('files/news/images'), $fileName);
            $file->move(public_path('storage/assets/img'), $fileName);
            // $request->document->move(public_path('files/news/images'), $fileName);
        }


        $fichiers = $request->file('fichiers')??[];

        $all_fichiers_names = [];
        foreach($fichiers as $fichier){

            $filename = $fichier->getClientOriginalName();
            $extension = $fichier->getClientOriginalExtension();

            $fileName = time().'-'.$filename.'.'.$extension  ;

            $all_fichiers_names[] = 'storage/files/news/fichiers/'.$fileName;

            $fichier->move(public_path('storage/files/news/fichiers'), $fileName);
            // $request->document->move(public_path('files/news/fichiers'), $fileName);
        }


        $actualite->titre_actualite = $request->titre_actualite;
        $actualite->contenu = $request->contenu;
        $actualite->slug = Str::slug($request->titre_actualite);
        $actualite->date_actu = $request->date_actu;
        $actualite->resume_actu = $request->resume_actu;

        if(!empty($all_fichiers_names)){

            $actualite->images = implode(",",$all_images_names);
        }
        if(!empty($all_fichiers_names)){

            $actualite->fichiers = implode(",",$all_fichiers_names);
        }
        $actualite->user_id = Auth::user()->id;
        
        $actualite->save();


        return redirect()->route("news.create")->with(["message"=>"Actualité bien mise à jour..."]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Actualite  $actualite
     * @return \Illuminate\Http\Response
     */
    public function destroy(Actualite $actualite)
    {
        //
    }
}
