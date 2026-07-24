<?php

namespace App\Http\Controllers;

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
