<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SpaAppointment;

class SpaAppointmentController extends Controller
{
    public function index(){
        return SpaAppointment::with('member')->get();
    }

    public function show($id){
        return SpaAppointment::with('member')->findOrFail($id);
    }

    public function store(Request $request){
        $request->validate([
            'member_id'=>'required|integer',
            'service_type'=>'required|string',
            'date'=>'required|date',
            'time'=>'required',
            'status'=>'required|string'
        ]);

        return SpaAppointment::create($request->all());
    }

    public function update(Request $request,$id){
        $spa = SpaAppointment::findOrFail($id);
        $spa->update($request->all());
        return response()->json($spa);
    }

    public function destroy($id){
        $spa = SpaAppointment::findOrFail($id);
        $spa->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
