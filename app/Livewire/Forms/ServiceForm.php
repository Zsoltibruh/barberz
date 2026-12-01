<?php

namespace App\Livewire\Forms;

use App\Models\Service;
use Livewire\Form;

class ServiceForm extends Form
{
    public Service $service;

    public string $name = '';

    public int $minimumDuration = 0;

    public int $minimumPrice = 0;

    public string $currency = 'HUF'; // Placeholder currency!

    public function setService(Service $service): void
    {
        $this->service = $service;
        $this->name = $service->name;
        $this->minimumDuration = $service->minimum_duration;
        $this->minimumPrice = $service->minimum_price;
        $this->currency = $service->currency;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'minimumDuration' => ['required', 'numeric', 'between:5,300', 'multiple_of:5'],
            'minimumPrice' => ['required', 'numeric', 'multiple_of:10', 'min:2000', 'min_digits:4'],
            // TODO: Barbershop based minimum minimum_price validation (current value is a placeholder)
            'currency' => ['required'],
        ];
    }

    public function create(): void
    {
        $this->validate();
        Service::create([
            'name' => $this->name,
            'minimum_duration' => $this->minimumDuration,
            'minimum_price' => $this->minimumPrice,
            'currency' => $this->currency,
        ]);
    }

    public function modify(): void
    {
        $this->validate();
        $this->service->update([
            'name' => $this->name,
            'minimum_duration' => $this->minimumDuration,
            'minimum_price' => $this->minimumPrice,
            'currency' => $this->currency,
        ]);
    }
}
