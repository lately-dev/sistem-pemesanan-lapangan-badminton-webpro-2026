<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoutingController extends Controller
{
    public function routing()
    {
        return '
            <form action="/fufufafa" method="POST">
                <input type="hidden" name="_token" value="' . csrf_token() . '">
                <button type="submit">Kirim POST</button>
            </form>
        ';    
    } 

    public function wowok() 
    {
        return "Form berhasil dikirim!";
    }
}
