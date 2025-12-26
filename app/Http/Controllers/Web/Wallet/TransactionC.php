<?php

namespace App\Http\Controllers\Web\Wallet;

use App\Http\Controllers\Controller;
use App\Models\Wallet\Transactions;
use Illuminate\Http\Request;

class TransactionC extends Controller
{
    //
    public function index (Request $request) {
        try {
            $sdate = $request->s_date ?? '';
            $edate = $request->e_date ?? '';
            $sql = Transactions::with('user','wallet');

            if ($sdate!='' && $edate!='') {
                $sql->where(function($q) use ($sdate,$edate){
                    $q->where('created_at','>=',$sdate);
                    $q->where('created_at','<=',$edate);
                });
            }
            $datas = $sql->orderBy('id','desc')->paginate(10);

            return view('wallet.transactions',compact('datas','sdate','edate'));

        } catch (\Exception $e) {
            abort(404);
        }
        
    }
}
