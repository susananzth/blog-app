<?php

namespace Tests\Feature\Auth;

use App\Models\City;
use App\Models\Country;
use App\Models\DocumentType;
use App\Livewire\Auth\Register;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = Livewire::test(Register::class)
            ->set('first_name', fake()->firstName())
            ->set('last_name', fake()->lastName())
            ->set('document_type_id', DocumentType::inRandomOrder()->first()->id)
            ->set('document_number', strval(fake()->randomNumber(8, true)))
            ->set('phone_code_id', Country::inRandomOrder()->first()->id)
            ->set('phone', strval(fake()->randomNumber(8, true)))
            ->set('email', 'nuevo@gmail.com')
            ->set('city_id', City::inRandomOrder()->first()->id)
            ->set('address', fake()->streetAddress())
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticated();
    }
}
