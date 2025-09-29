<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WellnessProgram;

class WellnessProgramController extends Controller
{
    public function index(){
        return WellnessProgram::all();
    }

    public function show($id){
        return WellnessProgram::findOrFail($id);
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string',
            'description'=>'required|string',
            'duration'=>'required|string',
            'price'=>'required|numeric'
        ]);

        return WellnessProgram::create($request->all());
    }

    public function update(Request $request,$id){
        $program = WellnessProgram::findOrFail($id);
        $program->update($request->all());
        return response()->json($program);
    }

    public function destroy($id){
        $program = WellnessProgram::findOrFail($id);
        $program->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
