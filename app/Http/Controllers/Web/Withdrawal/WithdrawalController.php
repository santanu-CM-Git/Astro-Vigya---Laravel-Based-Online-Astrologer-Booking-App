<?php

namespace App\Http\Controllers\Web\Withdrawal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Astrologer\{Withdrawal, MinimumWithdrawalAmount};
use DateTime;
use Session;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;

class WithdrawalController extends Controller
{
    private $RAZORPAY_KEY = 'rzp_test_GwHRJMGrMgQai7';
    private $RAZORPAY_SECRET = 'xbg7aSNwyz7mOZz8yiVN6R2A';


    #not use
    # WITHDRAWAL LIST PAGE
    public function withdrawalListPage()
    {
        $pending_withdrawal =  Withdrawal::with('astrologerName')->where('status', '0')->orderBy('status', 'desc')->count();
        $approve_withdrawal =  Withdrawal::with('astrologerName')->where('status', '1')->orderBy('status', 'desc')->count();
        $release_withdrawal =  Withdrawal::with('astrologerName')->where('status', '2')->orderBy('status', 'desc')->count();
        $reject_withdrawal =  Withdrawal::with('astrologerName')->where('status', '3')->orderBy('status', 'desc')->count();

        $withdrawalList = Withdrawal::with('astrologerName')->orderBy('status', 'asc')->get();
        $count = count($withdrawalList);
        return view('withdrawal.withdrawalsList', compact('count', 'withdrawalList', 'pending_withdrawal', 'approve_withdrawal', 'release_withdrawal', 'reject_withdrawal'));
    }

    #not use
    # WITHDRAWAL STATUS UPDATES
    public function updateWithdrawalStatus(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'status' => 'required|string' // Ensure status is validated as a string
        ]);
        $id = $request->id;
        if ($request->status=='Approve') {
            $status = '1';
        } else if ($request->status=='Reject') {
            $status = '3';
        }
        Log::info($status);
        $withdrawal = Withdrawal::find($id);
        $withdrawal->status = $status;
        $withdrawal->update();

        return response()->json(['success' => true, 'message' => 'Withdrawal status updated successfully.']);
    }

    #not use
    # STATUS WISH WITHDRAWAL LIST
    public function statusWishWithdrawalList(Request $request)
    {
        if (!empty($request->status)) {
            $withdrawalList = Withdrawal::with('astrologerName')->where('status', $request->status)->get();
        } else if ($request->status === '0') {
            $withdrawalList = Withdrawal::with('astrologerName')->where('status', '0')->get();
        } else {
            $withdrawalList = Withdrawal::with('astrologerName')->get();
        }
        $count = count($withdrawalList);

        if ($count > 0) {
            foreach ($withdrawalList as $key => $withdrawal) { ?>
                <tr>
                    <td><?= $key + 1 ?></td>
                    <td><?= $withdrawal->astrologerName->full_name ?? 'N/A' ?></td>
                    <td><?= $withdrawal->astrologerName->mobile ?? 'N/A' ?></td>
                    <td><?= $withdrawal->available_balance ?? '0' ?></td>
                    <td><?= $withdrawal->withdrawal_amount ?? '0' ?></td>
                    <?php
                    $date = new DateTime($withdrawal->withdrawl_date);
                    $formattedDate = $date->format('d F Y');
                    ?>
                    <td><?= $formattedDate ?> </td>
                    <td><?= $withdrawal->razorpay_payment_id ?? 'N/A' ?> </td>

                    <td>
                        <?php if ($withdrawal->status === '0') { ?>
                            <span class="badge badge-warning">Pending</span>
                        <?php } else if ($withdrawal->status === '1') { ?>
                            <span class="badge badge-success">Approve</span>
                        <?php } else if ($withdrawal->status === '2') { ?>
                            <span class="badge badge-primary">Released</span>
                        <?php } else { ?>
                            <span class="badge badge-danger">Reject</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($withdrawal->status === '0' || $withdrawal->status === '1') { ?>
                            <form class="update-status-form" data-id="<?= $withdrawal->id ?>" method="post">
                                <div class="row">
                                    <div class="col-md-7">
                                        <select class="form-control status-select" name="status" id="status-<?= $withdrawal->id ?>">
                                            <option value="" selected>--select--</option>
                                            <option value="1">Approve</option>
                                            <option value="3">Reject</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="button" value="Submit" class="btn btn-primary submit-status">
                                    </div>
                                </div>
                            </form>
                        <?php } else if ($withdrawal->status === '2') { ?>
                            <span class="badge badge-success"> <i class="fa-regular fa-money-bill-1"></i> Payment Successfull</sapn>
                            <?php } else { ?>
                                <i class="fa-solid fa-circle-xmark" style="color: red;"></i>
                            <?php } ?>
                    </td>
                    <td style="text-align: center;">
                        <?php if ($withdrawal->status === '0' || $withdrawal->status === '1' || $withdrawal->status === '3') { ?>
                            <div class="dropdown">
                                <button class="dropbtn" style="border-radius: 9px;"><i class="fa-solid fa-thumbtack"></i> Release</button>
                                <div class="dropdown-content">
                                    <a class="dropdown-item" href="<?= url('admin/pay-astrologer-withdrawal-amount', $withdrawal->id) ?>"><i class="fa-solid fa-money-bill-1-wave"></i> Payment</a>
                                </div>
                            </div>
                        <?php } else { ?>
                            <i class="fa-solid fa-circle-xmark" style="color: red;"></i>
                        <?php } ?>

                    </td>

                </tr>
            <?php }
        } else { ?>
            <tr>
                <td colspan="10" class="text-center">
                    <h1 style="text-align:center;color:red">No records found.</h1>
                </td>
            </tr>
            < <?php }
    }


    # MINIMUM WITHDRAW AMOUNT
    public function minimumWithdrawalAmountPage()
    {
        $minimumWithdrawalAmount = MinimumWithdrawalAmount::get();
        $count = count($minimumWithdrawalAmount);
        return view('withdrawal.minimumWithdrawal', compact('count', 'minimumWithdrawalAmount'));
    }

    # ADD MINIMUM WITHDRAW AMOUNT PAGE
    public function addMinimumWithdrawalAmountPage()
    {
        return view('withdrawal.addMinimumWithdrawalAmount');
    }

    # ADD MINIMUM WITHDRAW AMOUNT
    public function addMinimumWithdrawalAmount(Request $request)
    {
        try {
            $validate = $request->validate([
                'withdrawal_amount' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $addWithdrawal = new MinimumWithdrawalAmount;
            $addWithdrawal->withdrawal_amount = $request->withdrawal_amount;
            $addWithdrawal->status = $request->status;
            $addWithdrawal->save();
            return redirect()->route('minimumWithdrawalAmount')->with('success', 'Withdrawal amount added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('minimumWithdrawalAmount')->with('error', $e->getMessage());
        }
    }

    # ADD MINIMUM WITHDRAW AMOUNT PAGE
    public function editMinimumWithdrawalAmountPage($withdrawal_id)
    {
        $editWithdrawalAmount = MinimumWithdrawalAmount::find($withdrawal_id);
        return view('withdrawal.editMinimumWithdrawalAmount', compact('editWithdrawalAmount'));
    }

    # UPDATE YEAR OF EXPERIENCE
    public function updateMinimumWithdrawalAmount(Request $request, $withdrawal_id)
    {
        try {
            $request->validate([
                'withdrawal_amount' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $update = MinimumWithdrawalAmount::where('id', $withdrawal_id)->first();
            $update->withdrawal_amount = $request->withdrawal_amount;
            $update->status = $request->status;
            $update->update();

            return redirect()->route('minimumWithdrawalAmount')->with('success', 'Withdrawal amount update successfully!');
        } catch (\Exception $e) {
            return redirect()->route('minimumWithdrawalAmount')->with('error', 'Withdrawal amount update unsuccessfully!');
        }
    }

    # PAY WITHDRAWAL AMOUNT
    public function payWithdrawalAmountPage($withdrawal_id)
    {
        $withdrawalDetails = Withdrawal::with('astrologerName')->where('id', $withdrawal_id)->orderBy('status', 'asc')->first();
        $withdrawalAmount = $withdrawalDetails->withdrawal_amount;
        $astrologerName = $withdrawalDetails->astrologerName->full_name;
        $astrologerDisplayName = $withdrawalDetails->astrologerName->display_name;
        return view('withdrawal.payWithwrawalPage', compact('withdrawalAmount', 'astrologerName'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $input = $request->all();

        $api = new Api($this->RAZORPAY_KEY, $this->RAZORPAY_SECRET);
        $payment = $api->payment->fetch($input['razorpay_payment_id']);
        if (count($input) && !empty($input['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount' => $payment['amount']));

                $updateWithdrawal = Withdrawal::where('id', $input['withdrawal_id'])->first();
                $updateWithdrawal->razorpay_payment_id = $response['id'];
                $updateWithdrawal->status = '2';
                $updateWithdrawal->payment_response = json_encode((array)$response);

                $updateWithdrawal->update();

                //  return redirect()->route('withdrawal.list.page')->with('success', 'Payment Success');
                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                //return $e->getMessage();
                return redirect()->route('withdrawal.list.page')->with('error', 'payment error!');
            }
        }
    }
    

    #use
    #withdrawal
    public function withdrawal (Request $request) {
        try {
            $sdate = $request->s_date ?? '';
            $edate = $request->e_date ?? '';
            
            $sql = Withdrawal::orderBy('id','desc')->with('astrologerName');

            if ($sdate !='' && $edate != '') {
            $sql->where(function($q) use ($sdate,$edate) {
                $q->where('withdrawl_date','>=',$sdate);
                $q->where('withdrawl_date','<=',$edate);
            });
            }
            $withdrawals = $sql->paginate(10);
            // dd($withdrawal);
            return view('withdrawal.withdrawalsList',compact('withdrawals','sdate','edate'));
        } catch (\Exception $e) {
            abort(404);
        }
    }
}


    
