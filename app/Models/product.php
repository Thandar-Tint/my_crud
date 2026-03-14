<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'qty',
        'price',
        'description'
       ];


}
// $fillable ဆိုတာ Laravel Eloquent Model ထဲမှာ အသုံးပြုတဲ့ Protection Mechanism (filter) တစ်ခုပါ။
/*
extends Model ဆိုတာက
Laravel ရဲ့ Model class Inheritance
ဒါကြောင့် Product model မှာ
save()
create()
update()
delete(), built-in functions တွေကို အသုံးပြုနိုင်ပါတယ်။

Testing အတွက် Factory feature ကို အသုံးပြုနိုင်ဖို့ ထည့်ထားတာပါ။
Factory က dummy data တွေ generate လုပ်ဖို့ အသုံးပြုပါတယ်။

protected $fillable = [ ... ]; အရမ်းအရေးကြီးပါတယ်
Mass Assignment Protection (Form ကလာတဲ့ data အများကြီးကို တစ်ခါတည်း model ထဲထည့်လိုက်တာကို ဆိုလိုပါတယ်။)
fillable ထဲမှာပါထားတဲ့ column တွေပဲ database ထဲဝင်မယ်
မကာကွယ်ထားရင် user က unwanted field တွေကိုပါ ထည့်နိုင်

*/