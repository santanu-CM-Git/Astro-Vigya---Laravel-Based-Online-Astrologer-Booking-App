<?php

namespace App\Models\Astrologer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Astrologer\Language;

class AstrologerLanguage extends Model
{
    use HasFactory;
    //$table = 'astrologer_languages';
    protected $fillable = [
        'user_id',
        'language_id',
        'created_at',
        'updated_at'
    ];

    public function astrologer_language()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function language()
    {
        return $this->belongsTo(Language::class, 'language_id', 'id');
    }

    # Use AstrologerController
    protected function saveAstrologerLanguage($languages, $user_id)
    {
        $count = AstrologerLanguage::where(['user_id'=>$user_id])->count();
        if ($count>0) {
            AstrologerLanguage::where(['user_id'=>$user_id])->delete();
        }
        foreach ($languages as $lan) {
           $add_language = AstrologerLanguage::create(['user_id' => $user_id, 'language_id' => $lan]);
            $language_name = AstrologerLanguage::with('language')->where(['id'=>$add_language->id,'user_id' => $user_id])->first();
            $lang_name[] = $language_name->language->lang_name;
        }
        return $lang_name;
    }

    # use AstrologerController
    protected function updateAstrologerLanguage($languages, $user_id)
    {
        $delete_language = AstrologerLanguage::where('user_id', $user_id)->delete();
        foreach ($languages as $language) {
            $update_language = AstrologerLanguage::create(['user_id' => $user_id, 'language_id' => $language]);
            $language_name = AstrologerLanguage::with('language')->where(['id'=>$update_language->id,'user_id' => $user_id])->first();
            $lang_name[] = $language_name->language->lang_name;
        }
        return $lang_name;
    }

    # Use UserController
    protected function getLanguageName($astrologer_id)
    {
        $language = array();
        $language1 = AstrologerLanguage::with('language')->where('user_id', $astrologer_id)->get();
        foreach ($language1 as $key => $lan) {
            $language[$key] = ['language' => $lan->language->lang_name];
        }

        return $language;
    }
}
