<?php

namespace App\Livewire;

use App\Models\User;
use App\Services\MaxNotifier;
use Livewire\Component;

class CallbackForm extends Component
{
    public string $name = '';

    public string $phone = '';

    public bool $consent = false;

    public bool $sent = false;

    public function submit(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string'],
            'consent' => ['accepted'],
        ], [
            'name.required' => 'Укажите имя',
            'name.max' => 'Имя слишком длинное',
            'phone.required' => 'Укажите номер телефона',
            'consent.accepted' => 'Необходимо согласие на обработку персональных данных',
        ]);

        $digits = preg_replace('/\D/', '', $this->phone);
        if (str_starts_with($digits, '8')) {
            $digits = '7'.substr($digits, 1);
        }

        if (! preg_match('/^7\d{10}$/', $digits)) {
            $this->addError('phone', 'Введите номер телефона полностью.');

            return;
        }

        $admin = User::where('status', 'admin')->first();
        $recipientId = $admin?->max_user_id ?: config('services.max.admin_user_id');

        if ($recipientId) {
            $text = "📞 Заявка на обратный звонок по сайту\n"
                .'Имя: '.$this->name."\n"
                .'Телефон: '.$this->phone;

            try {
                app(MaxNotifier::class)->send((int) $recipientId, $text);
            } catch (\Throwable $e) {
                \Log::error('MAX callback notify failed', ['error' => $e->getMessage()]);
            }
        }

        $this->sent = true;
        $this->reset(['name', 'phone']);
        $this->resetErrorBag();
    }

    public function resetForm(): void
    {
        $this->sent = false;
    }

    public function render()
    {
        return view('livewire.callback-form');
    }
}
