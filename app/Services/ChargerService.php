<?php

namespace App\Services;

use App\Models\Charger;

class ChargerService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}
    public function getAllChargers()
    {
        return Charger::with(['station', 'connectors'])->latest()->get();
    }

    public function createCharger(array $data)
    {
        return Charger::create($data);
    }

    public function updateCharger(Charger $charger, array $data)
    {
        $charger->update($data);
        return $charger->fresh();
    }

    public function deleteCharger(Charger $charger)
    {
        return $charger->delete();
    }
}
