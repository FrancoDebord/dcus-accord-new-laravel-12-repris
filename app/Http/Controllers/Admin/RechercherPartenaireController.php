<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class RechercherPartenaireController extends Controller
{
    //

    function __construct()
    {
        
    }

    function rechercherPartenaire(){

        return view("admin.partenaire.rechercher-partenaire");
    }
}
