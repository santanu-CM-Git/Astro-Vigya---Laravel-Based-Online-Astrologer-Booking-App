<?php

namespace App\Http\Controllers\Web\Language;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Astrologer\Language;

class Languages extends Controller
{
    //
    public function list () {
        $languages = Language::whereIn('status',['0','1'])->get();
        // dd($languages);
        return view('languages.list',compact('languages'));
    }

    public function add () {
        return view('languages.add');
    }

    public function submit (Request $request) {
        try {
            $request->validate([
                'lang_name' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $lang = new Language();
            $lang->lang_name = $request->lang_name;
            $lang->status = $request->status;
            $lang->save();

            return redirect()->route('lang.list')->with('success', 'added successfully!');
        } catch (\Exception $e) {
            return redirect()->route('lang.list')->with('error', $e->getMessage());
        }
    }

    public function edit ($edit_id) {
        $language = Language::find($edit_id);
        return view('languages.edit',compact('language'));
    }

    public function update (Request $request, $update_id) {
        try {
            $request->validate([
                'lang_name' => 'required|string|max:255',
                'status' => 'required',
            ]);

            $lang = Language::find($update_id);
            $lang->lang_name = $request->lang_name;
            $lang->status = $request->status;
            $lang->update();

            return redirect()->route('lang.list')->with('success', 'updated successfully!');
        } catch (\Exception $e) {
            return redirect()->route('lang.list')->with('error', $e->getMessage());
        }
    }

    public function delete ($deleted_id) {
        // dd(deleted_id);
        $lang = Language::find($deleted_id);
        if ($lang) {
            $lang->status = '2';
            $lang->update();
            return redirect()->route('lang.list')->with('success', 'Languages deleted successfully!');
        return redirect()->route('lang.list')->with('error', 'Languages not found!');
        }
    }

}
