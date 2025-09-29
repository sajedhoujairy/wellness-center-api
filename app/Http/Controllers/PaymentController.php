<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index(){
        return Payment::with('member')->get();
    }

    public function show($id){
        return Payment::with('member')->findOrFail($id);
    }

    public function store(Request $request){
        $request->validate([
            'member_id'=>'required|integer',
            'amount'=>'required|numeric',
            'payment_date'=>'required|date',
            'payment_method'=>'required|string'
        ]);

        return Payment::create($request->all());
    }

    public function update(Request $request,$id){
        $payment = Payment::findOrFail($id);
        $payment->update($request->all());
        return response()->json($payment);
    }

    public function destroy($id){
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
