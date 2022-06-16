<?php


use App\Models\Address;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_create_screen_can_be_rendered()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/products/create');

        $response->assertStatus(302);
    }

    public function test_product_index_screen_can_be_rendered()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/products');

        $response->assertStatus(302);
    }

    public function test_product_edit_screen_can_be_rendered()
    {
        $product = Product::factory()->for(Category::factory()->create())->create();

        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/products/'.$product->id.'/edit');

        $response->assertStatus(302);
    }

    public function test_product_screen_can_be_rendered()
    {
        $user = User::factory()->create();
        $product = Product::factory()->for(Category::factory()->create())->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/products/'.$product->id);

        $response->assertStatus(302);
    }

    public function test_product_shop_screen_can_be_rendered()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/shop');

        $response->assertStatus(302);
    }

}
