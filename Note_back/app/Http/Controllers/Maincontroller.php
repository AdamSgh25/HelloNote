<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Persone,Note};
use Illuminate\Support\Facades\Auth;

class Maincontroller extends Controller
{

    public function main(Request $request){
        $user=Auth::user();
        $note=Note::where('user_id',$user->id)->get();
        return response()->json($note);
    }

    public function favorite(Request $request){
        $user=Auth::user();
        $note=Note::where('user_id',$user->id)->where('is_favorite',true)->get();
        return response()->json($note);
    }

    public function trash(Request $request){
        $user=Auth::user();
        $note=Note::where('user_id',$user->id)->where('is_trash',true)->get();
        return response()->json($note);        
    }

}
