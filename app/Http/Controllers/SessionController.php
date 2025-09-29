<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;

class SessionController extends Controller
{
    public function index(){
        return Session::with('member','coach')->get();
    }

    public function show($id){
        return Session::with('member','coach')->findOrFail($id);
    }

    public function store(Request $request){
        $request->validate([
            'member_id'=>'required|integer',
            'coach_id'=>'required|integer',
            'session_type'=>'required|string',
            'date'=>'required|date',
            'time'=>'required',
            'status'=>'required|string'
        ]);

        return Session::create($request->all());
    }

    public function update(Request $request,$id){
        $session = Session::findOrFail($id);
        $session->update($request->all());
        return response()->json($session);
    }

    public function destroy($id){
        $session = Session::findOrFail($id);
        $session->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
