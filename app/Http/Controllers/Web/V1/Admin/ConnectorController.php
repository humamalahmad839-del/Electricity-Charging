<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConnectorRequest;
use App\Models\Charger;
use App\Models\Connector;
use App\Services\ConnectorService;
use Illuminate\Http\Request;

class ConnectorController extends Controller
{
    public function __construct(protected ConnectorService $connectorService) {}

    public function index()
    {
        $connectors = $this->connectorService->getAllConnectors();
        return view('content.admin.connectors.index', compact('connectors'));
    }

    public function create()
    {
        $chargers = Charger::with('station')->get();
        return view('content.admin.connectors.create', compact('chargers'));
    }

    public function store(ConnectorRequest $request)
    {
        $this->connectorService->createConnector($request->validated());

        return redirect()->route('admin.connectors.index')
            ->with('success', 'Connector created successfully.');
    }

    public function edit(Connector $connector)
    {
        $chargers = Charger::with('station')->get();
        return view('content.admin.connectors.edit', compact('connector', 'chargers'));
    }

    public function update(ConnectorRequest $request, Connector $connector)
    {

        $this->connectorService->updateConnector($connector, $request->validated());

        return redirect()->route('admin.connectors.index')
            ->with('success', 'Connector updated successfully.');
    }

    public function destroy(Connector $connector)
    {
        $this->connectorService->deleteConnector($connector);

        return redirect()->route('admin.connectors.index')
            ->with('success', 'Connector deleted successfully.');
    }
}
