<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\User\{SessionAstrologer, CustomerWalletRechargesDetails, OnlinePujaBooking, OnlineStoreBooking, StoreSubCategory};
use App\Models\Astrologer\{Month,AstrologerDetails, Withdrawal};
use App\Models\Puja\Puja;
use App\Models\Puja\PujaBooking;
use App\Models\Store\StoreBilling;
use App\Models\Store\StoreProduct;
use App\Models\Wallet\Transactions;
use App\Models\Wallet\Wallet;
use IcehouseVentures\LaravelChartjs\Facades\Chartjs;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Symfony\Component\HttpKernel\Attribute\Cache as AttributeCache;

class AdminController extends Controller
{
    public function dashboard_page()
    {
        
        $firstDate = \Carbon\Carbon::now()->startOfMonth()->toDateString();
        $lastDate = \Carbon\Carbon::now()->endOfMonth()->toDateString();
        

        $active_astrologer = AstrologerDetails::where(['show_status'=>'1'])->count();
        $pending_astrologer = AstrologerDetails::where(['show_status'=>'0'])->count();
        $active_user = User::where('role', 'user')->where(['status' => '1', 'blocked_by_admin' => '0'])->count();

        $transactions = Transactions::sum('amount');
        $withdrawal_amount = Withdrawal::sum('withdrawal_amount');
        $session_price = SessionAstrologer::sum('cost');
        
        $monthlysessions = SessionAstrologer::whereBetween('created_at',[$firstDate,$lastDate])->count();
        $monthly_purchase = StoreBilling::whereBetween('created_at',[$firstDate,$lastDate])->count();
        $monthly_puja_booking = PujaBooking::whereBetween('created_at',[$firstDate,$lastDate])->count();

        $online = AstrologerDetails::where(['active_status'=>'1'])->count();
        $busy = AstrologerDetails::where(['active_status'=>'1','session_status'=>'1'])->count();
        
        // $total_earning = Cache::remember('total_earning', 60, function () {
        //     return SessionAstrologer::sum('cost');
        // });
    

        return view('dashboard', compact(
            'active_astrologer',
            'pending_astrologer',
            'active_user',
            'transactions',
            'withdrawal_amount',
            'session_price',
            'monthlysessions',
            'monthly_purchase',
            'monthly_puja_booking',
            
            'online',
            'busy'
        ));
    }



    


    # DASHBOARD 
    public function dashboard()
    {
        
        $session_price = SessionAstrologer::sum('cost');

        $total_astrologer = User::where('role', 'astrologer')->count();
        $active_astrologer = User::where('role', 'astrologer')->where(['status' => '1', 'blocked_by_admin' => '0'])->count();
        $total_user = User::where('role', 'user')->count();
        $active_user = User::where('role', 'user')->where(['status' => '1', 'blocked_by_admin' => '0'])->count();
    }

    # USER LIST 
    public function userList(Request $request)
    {
        $sql = User::where(['role' => 'user'])->whereIn('blocked_by_admin', ['0', '1'])->with('wallet')->orderBy('id', 'desc');
        $userCount = $sql->count();

        // Apply search filters dynamically
        if ($request->filled('search')) {
            $search = $request->input('search');
            $sql->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('mobile', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $userList  = $sql->paginate(10);
        // dd($userList);
        return view('user.userList', compact('userList', 'userCount'));
    }
    public function userlist_export () {
        // Fetch user data
        $users = User::where(['role' => 'user'])->with('wallet')->get();

        // Create a new Spreadsheet object
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set sheet title and header
        $sheet->setTitle('User List');
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Name');
        $sheet->setCellValue('C1', 'Email');
        $sheet->setCellValue('D1', 'Mobile');
        $sheet->setCellValue('E1', 'Wallet Balance');
        $sheet->setCellValue('F1', 'Joining Date');
        $sheet->setCellValue('G1', 'Status');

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
            $sheet->setCellValue('E' . $row, $user->wallet->balance ?? 0);
            $sheet->setCellValue('F' . $row, $user->created_at ?? 0);
            $sheet->setCellValue('G' . $row, $user->status == 1 ? 'Approved' : 'Blocked');
            $row++;
        }

        // Add borders to all cells
        $sheet->getStyle('A1:F' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Output file for download
        $fileName = 'user_list.xlsx';
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
        exit;
    }
    # USER BLOCK OR UNBLOCK BY ADMIN
    public function userBlockUnblock(Request $request)
    {
        $status = $request->blocked_by_admin === '1' ? '4' : '1';
        $blocked_by_admin = $request->blocked_by_admin === '1' ? '1' : '0';

        $updateUser = User::find($request->user_id);
        $updateUser->blocked_by_admin = $blocked_by_admin;
        $updateUser->status = $status;
        $updateUser->update();
        return response()->json(['success' => true]);
    }

    # USER ASTROLOGY PAGE
    public function userAstrologyPage($user_id)
    {
        $sql = SessionAstrologer::where('user_id', $user_id);
        $total_session = $sql->count();

        if ($total_session > 0) {
            $total_session_time = $sql->sum('total_session_time');
            // $total_time = $this->minutesToTime($total_session_time);
        } else {
            $total_session_time = 0;
        }

        $complete_session = SessionAstrologer::where('user_id', $user_id)->where('session_status', '2')->count();
        $incomplete_session = SessionAstrologer::where('user_id', $user_id)->where('session_status', '3')->count();
        $user_details = User::where(['id'=>$user_id])->first();
        $wallet = Wallet::where(['user_id'=>$user_id])->first();
        // $available_price = CustomerWalletRechargesDetails::where('user_id', $user_id);
        // $total_recharges =  $available_price->value('available_price');
        // $session_price = $available_price->value('session_price');
        // $user_price = ($total_recharges - $session_price);

        $session_details = SessionAstrologer::where('user_id', $user_id)->with('userName', 'astrologerName')->get();

        return view('user.astrologyPage', compact('user_details','wallet','total_session', 'total_session_time', 'complete_session', 'incomplete_session', 'session_details'));
    }

    public function userPujaPage ($user_id) {
        $sql = PujaBooking::where(['user_id'=>$user_id])->with('astrologer','puja','puja_availability','transaction');
        
        $data = $sql->get();
        $totalAmount = $sql->get()->pluck('transaction')->flatten()->sum('amount');
        return view('user.bookingPuja',compact('data','totalAmount'));
    }

    public function userwalletPage ($user_id) {
        $wallet = Wallet::where(['user_id'=>$user_id])->first();
        $sql = Transactions::where(['user_id'=>$user_id]);
        $total_spend = $sql->sum('amount');
        $transactions = $sql->get();
        return view('user.walletRechargeList',compact('total_spend','wallet','transactions'));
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


    

    
}
