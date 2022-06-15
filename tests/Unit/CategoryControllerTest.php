<?php


use App\Models\Address;
use App\Models\Category;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_create_screen_can_be_rendered()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/categories/create');

        $response->assertStatus(302);
    }

    public function test_category_index_screen_can_be_rendered()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/categories');

        $response->assertStatus(302);
    }

    public function test_category_screen_can_be_rendered()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/categories/'.$category->id);

        $response->assertStatus(302);
    }

    public function test_category_edit_screen_can_be_rendered()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);
        $category = Category::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/categories/'.$category->id.'/edit');

        $response->assertStatus(302);
    }

    public function test_admin_can_create_category()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->post('/categories', [
            'title' => 'Title',
            'description' => 'Description',
        ]);

        $response->assertStatus(302);
    }

    public function test_admin_can_update_category()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);
        $category = Category::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->patch('/categories/'.$category->id, [
            'title' => 'Title',
            'description' => 'Description',
        ]);

        $response->assertStatus(302);
    }

    public function test_admin_can_delete_category()
    {
        $user = User::factory()->create([
            'type' => 'administrateur'
        ]);
        $category = Category::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->delete('/categories/'.$category->id, [
            'title' => 'Title',
            'description' => 'Description',
        ]);

        $response->assertStatus(302);
    }

}
