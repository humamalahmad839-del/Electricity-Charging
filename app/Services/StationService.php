<?php

namespace App\services;

use App\Models\Station;

class StationService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getAllStations()
    {
        return Station::with(['location', 'chargers.connectors'])->latest()->get();
    }

    public function createStation(array $data)
    {
        return Station::create($data);
    }

    public function updateStation(Station $station, array $data)
    {
        $station->update($data);
        return $station->fresh();
    }

    public function deleteStation(Station $station)
    {
        return $station->delete();
    }

    public function getActiveStationsForDriver()
    {
        return Station::with(['location', 'chargers.connectors'])
            ->where('status', 'active')
            ->get();
    }

    /**
     * جلب تفاصيل محطة معينة للسائق
     */
    public function getStationDetailsForDriver(int $id)
    {
        return Station::with(['location', 'chargers.connectors'])
            ->where('status', 'active')
            ->find($id);
    }
}
