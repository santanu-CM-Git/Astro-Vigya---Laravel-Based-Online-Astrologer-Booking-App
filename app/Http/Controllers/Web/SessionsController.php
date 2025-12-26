<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User\SessionAstrologer;
use Illuminate\Http\Request;

class SessionsController extends Controller
{
    //
    public function all_sessions_test(Request $request) {
        $title = 'All Sessions';
        $data = SessionAstrologer::orderBy('created_at','desc')->whereIn('session_status',['1','2'])->with('user','astrologer')->paginate(10);
        return view('sessions.session_list',compact('title','data'));
    }

    public function all_sessions (Request $request) {
        // dd($request->all());
        try {
            $request->validate([
                's_date'=>'nullable|date',
                'e_date'=>'nullable|date',
                'payment_type'=>'nullable|string',
                'status'=>'nullable|string'
            ]);
            $s_date = $request->s_date ?? '';
            $e_date = $request->e_date ?? '';
            $payment_type = $request->payment_type ?? '';
            $status = $request->status ?? '';
            // dd($status);
            $sql = SessionAstrologer::orderBy('created_at','desc');

            if (!empty($s_date) && !empty($e_date)) {
                $sql->whereBetween('session_date', [$s_date, $e_date]);
            }
            if (!empty($payment_type)) {
                if ($payment_type=='paid') {
                    $sql->where('cost','>',0);
                } else {
                    $sql->where('cost','=',0)
                        ->orWhereNull('cost');
                }
            }
            if (!empty($status)) {
                $sql->where(['session_status'=>$status]);
            } else {
                $sql->whereIn('session_status',['1','2','3']);
            }
            $data = $sql->with('user','astrologer')->paginate(10);
            // dd($data);
            $title = 'Sessions';
            
            return view('sessions.session_list',compact('title','data','s_date','e_date','payment_type','status'));

        } catch (\Exception $e) {
            return abort(404);
        }
    }

    public function pending_sessions (Request $request) {
        try {
            $title = 'Pending Session';
            $data = SessionAstrologer::orderBy('created_at','desc')->where('session_status','1')->with('user','astrologer')->paginate(10);
            // dd($data);
            return view('sessions.session_pending_list',compact('title','data'));
        } catch (\Exception $e) {
            return abort(404);
        }
    }

}
