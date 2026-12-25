<?php

use App\Livewire\CallbackForm;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test(CallbackForm::class)
        ->assertStatus(200);
});

it('sends a max notification to the admin on submit', function () {
    Http::fake(['*' => Http::response([], 200)]);

    $admin = User::factory()->create(['status' => 'admin']);
    $admin->forceFill(['max_user_id' => '555777'])->save();

    Livewire::test(CallbackForm::class)
        ->set('name', 'Иван')
        ->set('phone', '+7(999)123-45-67')
        ->set('consent', true)
        ->call('submit')
        ->assertSet('sent', true)
        ->assertHasNoErrors();

    Http::assertSent(fn ($request) => str_contains($request->url(), 'user_id=555777')
        && str_contains($request['text'], 'Имя: Иван')
        && str_contains($request['text'], 'Телефон: +7(999)123-45-67'));
});

it('validates required fields, consent and phone format', function () {
    Livewire::test(CallbackForm::class)
        ->set('name', '')
        ->set('phone', '')
        ->call('submit')
        ->assertHasErrors(['name', 'phone', 'consent'])
        ->assertSet('sent', false);

    Livewire::test(CallbackForm::class)
        ->set('name', 'Иван')
        ->set('phone', '+7(999)123')
        ->set('consent', true)
        ->call('submit')
        ->assertHasErrors(['phone'])
        ->assertSet('sent', false);
});
