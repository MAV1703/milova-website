<?php

namespace App\Livewire;

use Livewire\Component;

class RoiCalculator extends Component
{
    public string $siteType = 'landing';

    public int $clients = 10;

    public int $avgCheck = 3000;

    private const SITE_COSTS = [
        'landing' => 10000,
        'business-card' => 15000,
        'clients' => 25000,
        'shop' => 30000,
    ];

    public function render()
    {
        $siteCost = self::SITE_COSTS[$this->siteType];
        $currentRevenue = $this->clients * $this->avgCheck;
        $newRevenue = ($this->clients * 1.3) * $this->avgCheck;
        $monthlyGain = $newRevenue - $currentRevenue;
        $paybackDays = $monthlyGain > 0 ? (int) round(($siteCost / $monthlyGain) * 30) : null;

        return view('livewire.roi-calculator', [
            'siteTypes' => [
                'landing' => ['label' => 'Лендинг', 'price' => 10000],
                'business-card' => ['label' => 'Сайт-визитка', 'price' => 15000],
                'clients' => ['label' => 'Приём клиентов', 'price' => 25000],
                'shop' => ['label' => 'Интернет-магазин', 'price' => 30000],
            ],
            'siteCost' => $siteCost,
            'paybackDays' => $paybackDays,
        ]);
    }
}
