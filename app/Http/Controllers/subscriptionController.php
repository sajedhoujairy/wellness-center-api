<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    public function index(){
        return Subscription::with('member')->get();
    }

    public function show($id){
        return Subscription::with('member')->findOrFail($id);
    }

    public function store(Request $request){
        $request->validate([
            'member_id'=>'required|integer',
            'type'=>'required|string',
            'start_date'=>'required|date',
            'end_date'=>'required|date',
            'status'=>'required|string'
        ]);

        return Subscription::create($request->all());
    }

    public function update(Request $request,$id){
        $subscription = Subscription::findOrFail($id);
        $subscription->update($request->all());
        return response()->json($subscription);
    }

    public function destroy($id){
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
