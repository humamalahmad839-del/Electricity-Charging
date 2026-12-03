<?php

namespace App\Services;

use App\Models\Connector;

class ConnectorService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getAllConnectors()
    {
        return Connector::with('charger.station')->latest()->get();
    }

    public function createConnector(array $data)
    {
        return Connector::create($data);
    }

    public function updateConnector(Connector $connector, array $data)
    {
        $connector->update($data);
        return $connector->fresh();
    }

    public function deleteConnector(Connector $connector)
    {
        return $connector->delete();
    }
}
