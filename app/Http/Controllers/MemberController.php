<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Coach;
use App\Models\Session;

class MemberController extends Controller
{
    // Get member with subscriptions & payments
    public function show($id)
    {
        $member = Member::with('payments', 'subscriptions')->find($id);
        return response()->json($member);
    }

    // Get coach with sessions
    public function coach($id)
    {
        $coach = Coach::with('sessions')->find($id);
        return response()->json($coach);
    }

    // Get session with member & coach
    public function session($id)
    {
        $session = Session::with('member', 'coach')->find($id);
        return response()->json($session);
    }
}
