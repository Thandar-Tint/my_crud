<?php

namespace App\Http\Controllers; //folder အတွင်းမှာရှိမယ်ဆိုတာ namespace သတ်မှတ်

use Illuminate\Http\Request; //Laravel ရဲ့ Request class ကို သုံးဖို့ import လုပ်ထားတာ

class HelloController extends Controller //Controller Class တစ်ခုဖန်တီး
{
    public function index()
        {
            return view('control');
        }

    
    public function index1()
        {
            return view('control');
        }
    

}
