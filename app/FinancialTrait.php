<?php

namespace App;
use App\Models\User\CustomerWalletRechargesDetails;

trait FinancialTrait
{
    public function test () {
        return 'test';
    }

    //User Wallet balance Check
    // protected function walletBalanceCheck($user_id)
    // {
    //     $sql = CustomerWalletRechargesDetails::where('user_id', $user_id);
    //     $user_wallet_balance = $sql->sum('available_price');
    //     $user_session_balance = $sql->sum('session_price');
    //     $user_available_balance = ($user_wallet_balance - $user_session_balance);

    //     return $user_available_balance;
    // }

    //Astrologer Wallet balance Check
    protected function briefcaseCheck () {

    }
}
