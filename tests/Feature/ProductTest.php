<?php

namespace Tests\Feature;
//ဒီ file က Feature Testing folder ထဲမှာရှိတယ် ဆိုတာကို Laravel ကိုပြော
//System behaviour / route / controller / page flow ကို စမ်းတာ
use Tests\TestCase;
//Laravel ရဲ့ base testing class ကို import လုပ်
//TestCaseက test run လုပ်နိုင်ဖို့, HTTP request simulation လုပ်နိုင်ဖို့, assertion method တွေသုံးနိုင်ဖို့ လိုအပ်ပါတယ်။
/*Assertion method
- Test result မှန်မမှန် စစ်ဆေးဖို့ သုံးတဲ့ method ဖြစ်ပါတယ်။
- Test ရေးတဲ့အခါ System behaviour ကို check လုပ်ပြီး “Expected result ရလာလား?”
  ဆိုတာ confirm လုပ်ဖို့ assertion ကို သုံးပါတယ် */
use App\Models\Product;
//Product model ကို test ထဲမှာ သုံးနိုင်အောင် import လုပ်တာပါ။
use Illuminate\Foundation\Testing\RefreshDatabase;
/*
Test run တိုင်း
database ကို fresh reset လုပ်ပေးတယ်
- test တစ်ခု run ပြီး database dirty မဖြစ်စေဘူး
- test တစ်ခုက နောက်တစ်ခုကို မထိခိုက်စေဘူး
- clean testing environment ရတယ်
- ဒါကို isolated testing လို့ခေါ်ပါတယ်။

*/

class ProductTest extends TestCase
{
    use RefreshDatabase; // import လုပ်ထားတဲ့ trait ကို class ထဲမှာ activate လုပ်

    public function test_product_list_page_loads(): void //test function
    //naming style က Behavior description style
    {
        $response = $this->get('/list'); //GET request simulation(User action simulation)
        //Laravel test system က Browser မသုံးဘဲ HTTP request simulation လုပ်ပေးတယ်
        /*ဒီနေရာမှာ /list route ကို GET request ပို့နေတယ်။
          same as http://localhost/my_crud/public/list              
        */
        $response->assertStatus(200); //Result verification 
        /* ဒီ line က server response status code ကို စစ်တာပါ။
           200 = OK (page load success)
           302 = Redirect
           404 = Not found
           ဒီ test ရဲ့ logic က: "/list page ကို request ပို့လိုက်တဲ့အခါ 
           server က error မပေးဘဲ success response ပြန်လာရမယ်” ဆိုတာကို စမ်းတာပါ။
        */
    }

    //page ကို request ပို့မယ်, assertion စစ်မယ်, no result value
    //Laravel PHPUnit rule အရ, function name က test_ နဲ့စရင် test အဖြစ်ယူ



    public function test_product_can_be_created(): void
    {
        //POST request simulation: form submit to POST /product route
        $response = $this->post('/product', [
            'name' => 'Test Laptop',
            'qty' => 5,
            'price' => 1500,
            'description' => 'Testing product',
        ]);

        //Check redirect to product list page, success redirect to /list
        $response->assertRedirect('/list'); //Result verification 

        //Check product record exists in database, products table ထဲ record ရှိမရှိ စစ်တာ
        /*database simulation Test run ပြီးတိုင်း database reset လုပ်တယ် (RefreshDatabase trait ကြောင့်)
          Real production database ကို မထိခိုက်ဘူး။ */
        $this->assertDatabaseHas('products', [
            'name' => 'Test Laptop',
            'qty' => 5,
            'price' => 1500,
            'description' => 'Testing product',
        ]);
    }

    public function test_product_name_is_required(): void
    {   //Product create form မှာ name မထည့်ရင် error ဖြစ်ရမယ်ဆိုတာကို စမ်း
        $response = $this->post('/product', [
            'name' => '',
            'qty' => 2,
            'price' => 500,
            'description' => 'No name test',
        ]);

        $response->assertSessionHasErrors(['name']);
        //assertion က Session ထဲမှာ validation error message ရှိမရှိ စစ်
        /*
        validation fail, redirect back, error message ကို session ထဲ save, view မှာ error ပြ
        ဒီ test က error session ထဲမှာရှိမရှိ စစ်တာပါ
        */
    } 

    public function test_product_can_be_updated(): void
    {   //update test code က CRUD testing
        $product = Product::create([ //product အဟောင်း create လုပ်ခြင်း
            'name' => 'Old Item',
            'qty' => 1,
            'price' => 100,
            'description' => 'Old desc',
        ]);

        $response = $this->put('/product/' . $product->id, [
            'name' => 'Updated Item',
            'qty' => 10,
            'price' => 900,
            'description' => 'Updated desc',
        ]);

        $response->assertRedirect('/list');

        $this->assertDatabaseHas('products', [//assertion က database ထဲမှာ updated record ရှိမရှိ စစ်
            'id' => $product->id,
            'name' => 'Updated Item',
            'qty' => 10,
            'price' => 900,
            'description' => 'Updated desc',
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::create([
            'name' => 'Delete Item',
            'qty' => 2,
            'price' => 200,
            'description' => 'Delete desc',
        ]);

        $response = $this->delete('/product/' . $product->id);

        $response->assertRedirect('/deleteProduct');

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    // -------------------------------------------
    public function test_search_returns_matching_product(): void
    {
        Product::create([
            'name' => 'Laptop',
            'qty' => 2,
            'price' => 1500,
            'description' => 'Electronics',
        ]);

        Product::create([
            'name' => 'Table',
            'qty' => 1,
            'price' => 200,
            'description' => 'Furniture',
        ]);

        $response = $this->get('/list?search=Lap');

        $response->assertStatus(200);
        $response->assertSee('Laptop');
        $response->assertDontSee('Table');
    }

    // -------------------------------------

    public function test_list_page_shows_all_products_when_no_search(): void
    {
        Product::create([
            'name' => 'Laptop',
            'qty' => 2,
            'price' => 1500,
            'description' => 'Electronics',
        ]);

        Product::create([
            'name' => 'Table',
            'qty' => 1,
            'price' => 200,
            'description' => 'Furniture',
        ]); //List page မှာပြသဖို့ data ရှိရမယ်။

        $response = $this->get('/list');

        $response->assertStatus(200);
        $response->assertSee('Laptop');
        $response->assertSee('Table');
    }

}
/*
Most Important Assertion Methods (Laravel Feature Testing)
$response->assertStatus(200); Page load success ဖြစ်မဖြစ် စစ်တာ
$response->assertRedirect('/list'); Form submit ပြီး redirect ဖြစ်မဖြစ် စစ်
$response->assertSee('Laptop'); Page HTML output ထဲမှာ text ပါမပါ စစ်
$response->assertDontSee('Table'); Page ထဲမှာ မပါရဘူးဆိုတာ စစ်
$response->assertSessionHasErrors(['name']);Validation error ဖြစ်မဖြစ် စစ်
$this->assertDatabaseHas('products', [...]); Record database ထဲရှိမရှိ စစ်
$this->assertDatabaseMissing('products', [...]); Record delete ဖြစ်ပြီး database ထဲမရှိတော့ဘူးလား စစ်
$response->assertOk(); assertStatus(200) နဲ့တူ
$response->assertViewIs('product.list');Correct view load ဖြစ်မဖြစ် စစ်
$response->assertJson([...]); JSON response structure စစ်


*/
?>