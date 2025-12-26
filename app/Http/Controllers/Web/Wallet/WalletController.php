<?php

namespace App\Http\Controllers\Web\Wallet;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User\{WalletPricePackage, WalletRecharge,CustomerWalletRechargesDetails};
use App\Models\Wallet\RechargePackages;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    # WALLET PRICE LIST PAGE
    public function walletPricePage()
    {
        $getPackagePrice = RechargePackages::whereIn('status', ['0', '1'])->orderBy('package_price', 'asc')->get();
        return view('wallet.walletPriceList', compact('getPackagePrice'));
    }

    # ADD WALLET PRICE PAGE
    public function addWalletPricePage()
    {
        return view('wallet.addWalletPrice');
    }

    # ADD WALLET PRICE
    public function addWalletPrice(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'package_price' => 'required',
            'status' => 'required',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        } else {
            $addPrice = new RechargePackages;
            $addPrice->package_price = $request->package_price;
            $addPrice->status = $request->status;
            $addPrice->save();
            return redirect()->route('recharge.package.list')->with('success', 'Wallet Price added successfully');
        }
    }

    # ADD WALLET PRICE PAGE
    public function editWalletPricePage($package_id)
    {
        $getPackagePrice = RechargePackages::find($package_id);
        return view('wallet.editWalletPrice', compact('getPackagePrice'));
    }

    # UPDATE WALLET PRICE
    public function updateWalletPrice(Request $request, $package_id)
    {
        // dd($request->all());
        $validate = Validator::make($request->all(), [
            'package_price' => 'nullable',
            'status' => 'nullable',
        ]);
        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        } else {
            $updatePrice = RechargePackages::find($package_id);
            $updatePrice->package_price = $request->package_price;
            $updatePrice->status = $request->status;
            $updatePrice->update();

            return redirect()->route('recharge.package.list')->with('success', 'Wallet Price updated successfully');
        }
    }

    # DELETE WALLET PRICE
    public function deleteWalletPrice($package_id)
    {
        $deletePrice = RechargePackages::find($package_id);
        if ($deletePrice) {
            $deletePrice->status = '2';
            $deletePrice->update();
            return redirect()->route('recharge.package.list')->with('success', 'Wallet Price deleted successfully');
        } else {
            return redirect()->route('recharge.package.list')->with('error', 'Wallet Price deleted unsuccessfully');
        }
    }

    # SEARCH WALLET PRICE
    public function searchWalletPrice(Request $request)
    {
        // dd($request->all());
        $search = $request->search;
        if ($request->search) {
            $getPackagePrice = RechargePackages::where('package_price', 'LIKE', '%' . $search . '%')->whereIn('status', ['0', '1'])->orderBy('package_price', 'asc')->get();
        } else {
            $getPackagePrice = RechargePackages::whereIn('status', ['0', '1'])->orderBy('package_price', 'asc')->get();
        }
        return view('wallet.walletPriceList', compact('getPackagePrice'));
    }

}
