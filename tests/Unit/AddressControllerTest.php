<?php

use App\Models\Address;
use App\Models\Category;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_address_create_screen_can_be_rendered()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/addresses/create');

        $response->assertStatus(302);
    }

    public function test_address_index_screen_can_be_rendered()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->get('/addresses');

        $response->assertStatus(302);
    }

    public function test_users_can_create_addresses()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->post('/addresses', [
            'street' => 'StreetTest',
            'number' => 'NumberTest',
            'zip_code' => '000',
            'city' => 'CityTest',
            'country' => 'CountryTest',
            'is_same_address' => 'true'
        ]);

        $response->assertStatus(302);
    }

    public function test_users_can_update_addresses()
    {
        $user = User::factory()->create();
        $address = Address::factory()->create();
        $address->users()->attach($user, ['isBilling' => 0, 'isDelivery' => 1]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response = $this->actingAs($user)->patch('/addresses/'.$address->id, [
            'street' => 'StreetTest',
            'number' => 'NumberTest',
            'zip_code' => '000',
            'city' => 'CityTest',
            'country' => 'CountryTest',
            'address_type' => 'delivery'
        ]);

        $response->assertStatus(302);
    }

}
