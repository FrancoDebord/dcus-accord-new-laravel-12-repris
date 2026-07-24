<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware("auth");
    }


    public function index(){

        $messages = Contact::orderBy("created_at","desc")->get();

        return view("admin.contact-message.contact-message",compact("messages"));
    }
}
