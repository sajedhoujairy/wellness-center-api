<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coach;

class CoachController extends Controller
{
    public function index(){
        return Coach::with('sessions')->get();
    }

    public function show($id){
        return Coach::with('sessions')->findOrFail($id);
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string',
            'specialty'=>'required|string',
            'email'=>'required|email|unique:coaches,email',
            'phone'=>'required|string',
            'hire_date'=>'required|date'
        ]);

        return Coach::create($request->all());
    }

    public function update(Request $request,$id){
        $coach = Coach::findOrFail($id);
        $coach->update($request->all());
        return response()->json($coach);
    }

    public function destroy($id){
        $coach = Coach::findOrFail($id);
        $coach->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
