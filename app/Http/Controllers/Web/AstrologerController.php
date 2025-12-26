<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Astrologer\{AstrologerDetails, AstrologerLanguage, AstrologerSpecializations, AstrologerBankDetails, AstrologerPlateformFee, Withdrawal};
use App\Models\User\{SessionAstrologer, FreeSessionTime, OnlinePujaBooking, CustomerFeedbackForm};
use App\Models\API\AstrologerView;
use App\Models\Puja\PujaBooking;
use App\Models\Wallet\Transactions;
use App\Models\Wallet\Wallet;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AstrologerController extends Controller
{
    # ASTROLOGER LIST
    public function astrologerList(Request $request)
    {
        $sql = User::where(['role' => 'astrologer'])->whereIn('status', ['0', '1', '3', '4', '2'])->orderBy('id', 'desc')->with('astrologer_details','plateform_fees');
        if ($request->filled('search')) {
            $search = $request->input('search');
            $sql->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('mobile', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $astrologerList = $sql->paginate(10);
        
        foreach ($astrologerList as $astrologer) {
            $sql = SessionAstrologer::select('cost','platform_commision')->where('astrologer_id', $astrologer->id);
            $session_details = $sql->get();

            //session
            $cost = $sql->sum('cost');
            $platform_commision = $sql->sum('platform_commision');
            $balance = $cost - $platform_commision;

            //puja
            $p_amount = PujaBooking::where(['astrologer_id'=>$astrologer->id])->with('transaction')->get()->pluck('transaction')->flatten()->sum('amount');
            $amount = $p_amount * 50/100;

            //withdrawal
            $withdrawal_amount = Withdrawal::where(['user_id'=>$astrologer->id])->sum('withdrawal_amount');
            $bal = $balance + $amount - $withdrawal_amount; 

            $session_count  =  SessionAstrologer::where('astrologer_id', $astrologer->id)->count();
            if(isset($astrologer->astrologer_details->rating)) {
                $rating = number_format($astrologer->astrologer_details->rating, 1);
            } else {
                $rating = 0;
            }
            $astrologer->extra = ['session_count'=>$session_count,'rating'=>$rating,'balance'=>$balance,'bal'=>$bal];

        }
        // dd($astrologerList);
                                            
        return view('astrologer.astrologerList', compact('astrologerList'));
    }

    #Astrologer list export
    public function astrologerListExport (Request $request) {
        // Fetch user data
        $users = User::where(['role' => 'astrologer'])->with('wallet')->get();

        // Create a new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set sheet title and header
        $sheet->setTitle('User List');
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Mobile');
        $sheet->setCellValue('E1', 'Status');

        // Format header row
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        $sheet->getStyle('A1:F1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Populate user data
        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A' . $row, $user->id);
            $sheet->setCellValue('B' . $row, $user->full_name ?? 'N/A');
            $sheet->setCellValue('C' . $row, $user->email ?? 'N/A');
            $sheet->setCellValue('D' . $row, $user->mobile ?? 'N/A');
            $sheet->setCellValue('E' . $row, $user->status == 1 ? 'Approved' : 'Not Approved');
            $row++;
        }

        // Add borders to all cells
        $sheet->getStyle('A1:F' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Output file for download
        $fileName = 'astrologer_list.xlsx';
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
        exit;
    }

    # ASTROLOGER DETAILS
    public function astrologerDetails($astrologer_id)
    {
        $astrologerDetails = AstrologerView::astrologerDetails($astrologer_id);
        // dd($astrologerDetails);
        $comment_list = CustomerFeedbackForm::where('astrologer_id', $astrologer_id)->with('customer_feedback', 'user_name')->paginate(3);
        $comment_count = count($comment_list);
        
        return view('astrologer.astrologerDetails1', compact('astrologer_id','astrologerDetails','comment_list','comment_count'));
    }

    # ASTROLOGER ADD PAGE
    public function addAstrologerPage()
    {
        return view('astrologer.addAstrologer');
    }

    # ADD NEW ASTROLOGER
    public function addAstrologer(Request $request)
    {
        try {
            $request->validate([
                'full_name' => 'required|string|max:255',
                'display_name' => 'required|string|max:255',
                'mobile' => 'required',
                'email' => 'required|email|unique:users',
                'gender' => 'required',
                'dob' => 'required',
            ]);

            if ($request->password) {
                $password = md5($request->password);
            } else {
                $password = null;
            }

            if ($request->profile_pic) {
                $image = $request->file('profile_pic');
                $imageName = date('Y-m-d-H-i-s') . rand(1000, 9999) . '.' . $image->getClientOriginalName();
                $ext =  $image->getClientOriginalExtension();
                $image->storeAs('public/astrologer', $imageName);
                $profile_pic = $imageName;
            }

            $user = new User();
            $user->full_name = $request->full_name;
            $user->display_name = $request->display_name;
            $user->mobile = $request->mobile;
            $user->email = $request->email;
            $user->password =  $password;
            $user->gender = $request->gender;
            $user->dob = $request->dob;
            $user->profile_pic = $profile_pic;
            $user->role = 'astrologer';
            $user->language = 'en';
            $user->save();

            $updateUser = User::where('id', $user->id)->first();
            $updateUser->status = '0';
            $updateUser->update();

            $savePlateFormFees = new AstrologerPlateformFee;
            $savePlateFormFees->user_id = $user->id;
            $savePlateFormFees->save();

            return redirect()->route('astrologer.list')->with('success', 'Astrologer added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('astrologer.list')->with('error', $e->getMessage());
        }
    }


    # EDIT ASTROLOGER PAGE
    public function editAstrologerPage($user_id)
    {
        $astrologerDetails = User::where('id', $user_id)->with('plateform_fees')->first();
        return view('astrologer.editAstrologer', compact('astrologerDetails'));
    }



    # UPDATE ASTROLOGER
    public function updateAstrologer(Request $request, $user_id)
    {
        //dd($user_id);
        try {
            $request->validate([
                'plateform_fees' => 'required',
            ]);

            $updatePlateFormFees = AstrologerPlateformFee::where('user_id', $user_id)->first();

            if (!empty($updatePlateFormFees)) {
                $updatePlateFormFees->plateform_fees = $request->plateform_fees;
                $updatePlateFormFees->fees_value = ($request->plateform_fees / 100);
                $updatePlateFormFees->update();
            } else {
                $updatePlateFormFees = new AstrologerPlateformFee;
                $updatePlateFormFees->user_id = $user_id;
                $updatePlateFormFees->plateform_fees = $request->plateform_fees;
                $updatePlateFormFees->fees_value = ($request->plateform_fees / 100);
                $updatePlateFormFees->save();
            }

            return redirect()->route('astrologer.list')->with('success', 'Astrologer update successfully!');
        } catch (\Exception $e) {
            return redirect()->route('astrologer.list')->with('error', $e->getMessage());
        }
    }


    # ASTROLOGER ASTROLOGY EARING PAGE
    public function astrologyEarningPage($user_id)
    {
        $astrologer = User::where(['id'=>$user_id])->first();
        $sql = SessionAstrologer::where('astrologer_id', $user_id);
        $total_session = $sql->count();

        if ($total_session > 0) {
            $total_session_time = $sql->sum('total_session_time');
        } else {
            $total_session_time = 0;
        }

        $total_earning = $sql->whereIn('session_status', ['1', '2'])->sum('cost');

        $complete_session = SessionAstrologer::where('astrologer_id', $user_id)->where('session_status', '2')->count();
        $pending_session = SessionAstrologer::where('astrologer_id', $user_id)->where('session_status', '0')->count();
        $incomplete_session = SessionAstrologer::where('astrologer_id', $user_id)->where('session_status', '3')->count();
        $active_session = SessionAstrologer::where('astrologer_id', $user_id)->where('session_status', '1')->count();
        $sql = SessionAstrologer::where('astrologer_id', $user_id)->with('userName');
        $session_details = $sql->get();
        $cost = $sql->sum('cost');
        $platform_commision = $sql->sum('platform_commision');
        $balance = $cost - $platform_commision;

        // $credit = Transactions::where(['user_id'=>$user_id,'transaction_type'=>'credit'])->sum('amount');
        // $debit = Transactions::where(['user_id'=>$user_id,'transaction_type'=>'debit'])->sum('amount');
        // $balance = $credit - $debit;
        // dd($session_details);
        return view('astrologer.astrologyEarningPage', compact('astrologer','total_earning', 'total_session_time', 'total_session', 'balance',
        'complete_session', 'pending_session', 'incomplete_session','active_session', 'session_details'));
    }

    #puja earnning page
    public function astrologerPujaEarningPage ($user_id) {
        $astrologer = User::where(['id'=>$user_id])->first();
        $sql = PujaBooking::where(['astrologer_id'=>$user_id])->with('user','puja','puja_availability','transaction');
        // Calculate the sum of `amount` in the related `transaction` model
        $totalAmount = $sql->get()->pluck('transaction')->flatten()->sum('amount');
        $data = $sql->get();
        return view('astrologer.pujaEarningPage',compact('data','totalAmount','astrologer'));
    }


    #astrologer withdrawal
    public function astrologerWithdrawal ($user_id) {
        $astrologer = User::where(['id'=>$user_id])->first();
        $sql = Withdrawal::where(['user_id'=>$user_id]);
        $sum = $sql->sum('withdrawal_amount');
        $withdrawals = $sql->get();
        return view('astrologer.astroWithdrawal',compact('astrologer','withdrawals','sum'));
    }

    


    # ASTROLOGER STATUS CHANGE
    public function astrologerStatusChange(Request $request, $user_id)
    {

        $user_details = User::where('id', $user_id)->with('astrologer_details')->first();
        $user_details->status = $request->status;
        $user_details->comment = $request->comment;
        if ($request->status === '1') {
            $user_details->astrologer_details->show_status = '1';
        } else {
            $user_details->astrologer_details->show_status = '0';
        }
        if ($request->status === '4') {
            $user_details->blocked_by_admin = '1';
        } else {
            $user_details->blocked_by_admin = '0';
        }

        $user_details->update();
        $user_details->astrologer_details->save();

        return redirect()->route('astrologer.list')->with('success', 'Astrologer status has been updated successfully.');
    }



    #----------------------------------------------------------------------------------------------------#
    # MINUTE COVERT
    private function timeToMinutes($time)
    {
        list($hours, $minutes, $seconds) = explode(':', $time);
        return $hours * 60 + $minutes + $seconds / 60;
    }

    # MINUTE TO TIME CONVERT 
    private function minutesToTime($minutes)
    {
        $hours = floor($minutes / 60); // Calculate the number of hours
        $remainingMinutes = $minutes % 60; // Calculate the remaining minutes
        $seconds = 0; // Since the input is in minutes, seconds start at 0

        return sprintf('%02d:%02d:%02d', $hours, $remainingMinutes, $seconds);
    }


    #--------------------------------------------------------------------------------------------------------#

    # ASTROLOGER BLOCK OR UNBLOCK BY ADMIN
    public function statusWishAstrologerList(Request $request)
    {
        $status = $request->status;
        $sql = User::where(['role' => 'astrologer'])->orderBy('id', 'desc')->with('plateform_fees');

        if ($request->status === 'pending') {
            $astrologerList = $sql->where('status', '0')->get();
            $astloger_count = count($astrologerList);
        } else if ($request->status === 'active') {
            $astrologerList = $sql->where('status', '1')->get();
            $astloger_count = count($astrologerList);
        } else if ($request->status === 'reject') {
            $astrologerList = $sql->where('status', '3')->get();
            $astloger_count = count($astrologerList);
        } else if ($request->status === 'blocked') {
            $astrologerList = $sql->where('status', '4')->get();
            $astloger_count = count($astrologerList);
        } else if ($request->status === 'all') {
            $astrologerList = $sql->get();
            $astloger_count = count($astrologerList);
        }



        if ($astloger_count > 0) {
            foreach ($astrologerList as $key => $astrologer) { ?>
                <tr>
                    <?php if (!empty($astrologer->profile_pic)) { ?>
                        <td class="avatar">
                            <div class="round-img">
                                <a href="#"><img class="rounded-circle" src="<?= asset('storage/astrologer/' . $astrologer->profile_pic) ?>" alt="Profile image" style="width: 100px;height: 100px;"></a>
                            </div>

                            <?php
                            $count  =  SessionAstrologer::where('astrologer_id', $astrologer->id)->count();
                            $sql = AstrologerDetails::where(['active_status' => '1', 'user_id' => $astrologer->id]);
                            $active_status = $sql->count();
                            $rating = number_format($sql->value('rating'), 1); ?>
                            <span class="badge badge-warning">★ <?= $rating ?></span><br>
                            <?php if ($count === 0) { ?>
                                <span class="badge badge-warning">New</span>
                            <?php } ?>
                            <?php if ($active_status > 0) { ?>
                                <span class="badge badge-success">Online</span>
                            <?php } else { ?>
                                <span class="badge badge-danger">Offline</span>
                            <?php } ?>
                        </td>
                    <?php } else { ?>
                        <td>
                            <div class="round-img">
                                <a href="#"><img class="rounded-circle" src="" alt="Profile image" style="width: 100px;height: 100px;"></a>
                            </div>
                            <?php
                            $count  =  SessionAstrologer::where('astrologer_id', $astrologer->id)->count();
                            $active_status = AstrologerDetails::where(['active_status' => '1', 'user_id' => $astrologer->id])->count();
                            if ($count === 0) { ?>
                                <span class="badge badge-warning">New</span>
                            <?php } ?>
                            <?php if ($active_status > 0) { ?>
                                <span class="badge badge-success">Online</span>
                            <?php } else { ?>
                                <span class="badge badge-danger">Offline</span>
                            <?php } ?>
                        </td>
                    <?php } ?>

                    <td><?= $astrologer->full_name ?? 'N/A' ?></td>
                    <td> <span><i class="fa-solid fa-phone"></i> Mobile :</span> <?= $astrologer->mobile ?? 'N/A' ?> , <br>
                        <span> <i class="fa-solid fa-envelope"></i> Email :</span> <?= $astrologer->email?? 'N/A' ?>
                    </td>

                    <td> <?= $astrologer->plateform_fees->plateform_fees ?? '0' ?> % &nbsp;&nbsp; <a href="<?= url('admin/edit-astrologer', $astrologer->id) ?>" style="color: #09aeff;"><i class="fa-solid fa-pen-to-square"></i> </a></td>

                    <td>
                        <?php
                        $show_status = AstrologerDetails::where('user_id', $astrologer->id)->value('show_status');
                        ?>

                        <?php if ($astrologer->status == '1') { ?>
                            <span class="badge badge-success" style="background-color: green;">Active</span>
                        <?php } elseif ($astrologer->status == '0') { ?>
                            <span class="badge badge-warning" style="background-color: orange;">Pending</span>
                        <?php } elseif ($astrologer->status == '4') { ?>
                            <span class="badge badge-danger" style="background-color: Red;">Inactive</span>
                        <?php } else { ?>
                            <span class="badge badge-danger" style="background-color: red;">Reject</span>
                        <?php } ?>
                    </td>

                    <td>
                        <a href="<?= url('admin/astrologer-details', $astrologer->id) ?>"> <span class=" " style="color: #000;"><i class="fa fa-eye"></i> View</span></a>&nbsp; &nbsp;&nbsp;
                    </td>
                    <?php
                    $set_availability = AstrologerDetails::where('user_id', $astrologer->id)->value('set_availability');
                    ?>
                    <td>
                        <?php if ($astrologer->status !== '0') { ?>
                            <?php if ($set_availability === '1') { ?>
                                <i class="fa-solid fa-book"></i><a href="<?= url('admin/astologer/puja-earning-page', $astrologer->id) ?>" style="color: #09aeff;"> Puja</a> &nbsp;&nbsp;&nbsp;&nbsp;
                            <?php } ?>

                            <i class="fa-solid fa-clipboard"></i><a href="<?= url('admin/astologer/astrology-earning-page', $astrologer->id) ?>" style="color: #09aeff;"> Astrology</a>
                        <?php } else {
                            echo "N/A";
                        } ?>
                    </td>
                    <td>
                        <?php if ($astrologer->status !== '0') { ?>
                            <i class="fa-solid fa-money-check"></i> <a href=" <?= url('admin/astrologer-balance-report', $astrologer->id) ?>" style="color: #09aeff;"> Balance </a>
                        <?php } else { ?>
                            N/A
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($astrologer->blocked_by_admin == '0') { ?>
                            <span class="badge badge-success" style="background-color: green;">Unblock</span>
                        <?php } else { ?>
                            <span class="badge badge-danger" style="background-color: red;">Block</span>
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

<?php  }
    }
}
