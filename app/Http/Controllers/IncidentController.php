<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $isAdmin = $user->hasRole('super_admin');

        $query = Incident::with(['shipment', 'creator', 'assignee'])
            ->orderByDesc('created_at');

        if (! $isAdmin) {
            $query->where('user_id', $user->id);
        }

        // Filtro de estado
        $status = $request->input('status', 'all');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // Filtro de origen
        $origin = $request->input('origin', 'all');
        if ($origin === 'proactive') {
            $query->where('origin', 'proactive');
        } elseif ($origin === 'my_reports') {
            $query->where('user_id', $user->id);
        }

        // Filtro de tipo
        $type = $request->input('type', 'all');
        if ($type && $type !== 'all') {
            $query->where('type', $type);
        }

        // Búsqueda por tracking
        if ($request->filled('search')) {
            $query->where('tracking_number', 'like', '%' . $request->input('search') . '%');
        }

        // Filtro de fecha
        $dateFilter = $request->input('date_filter', 'all');
        [$from, $to] = $this->dateRange($dateFilter, $request);
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        $incidents = $query->paginate(20)->withQueryString();

        return view('incidents.index', [
            'incidents' => $incidents,
            'types' => Incident::TYPES,
            'statuses' => Incident::STATUSES,
            'filters' => $request->only(['status', 'origin', 'type', 'search', 'date_filter', 'from', 'to']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tracking_number' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'in:' . implode(',', array_keys(Incident::TYPES))],
            'description' => ['required', 'string', 'max:2000'],
            'evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $shipment = Shipment::where('tracking_number', $data['tracking_number'])->first();
        if (! $shipment && is_numeric($data['tracking_number'])) {
            $shipment = Shipment::find($data['tracking_number']);
        }
        abort_unless($shipment, 404, 'Envío no encontrado.');
        $user = $request->user();
        if (! $user->hasRole('super_admin')) {
            abort_unless($shipment->user_id === $user->id, 403);
        }

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('incidents', 'public');
        }

        $incident = Incident::create([
            'folio' => 'INC-' . str_pad((string) (Incident::max('id') + 1), 6, '0', STR_PAD_LEFT),
            'user_id' => $user->id,
            'shipment_id' => $shipment->id,
            'tracking_number' => $shipment->tracking_number ?? $data['tracking_number'],
            'type' => $data['type'],
            'description' => $data['description'],
            'evidence_path' => $evidencePath,
            'status' => 'open',
            'origin' => 'user_report',
            'created_by' => $user->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'id' => $incident->id, 'folio' => $incident->folio]);
        }

        return back()->with('status', 'Incidencia ' . $incident->folio . ' creada.');
    }

    protected function dateRange(string $filter, Request $request): array
    {
        $today = now()->toDateString();
        switch ($filter) {
            case 'today':
                return [$today, $today];
            case 'this_week':
                return [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()];
            case 'last_week':
                return [now()->subWeek()->startOfWeek()->toDateString(), now()->subWeek()->endOfWeek()->toDateString()];
            case 'this_month':
                return [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()];
            case 'last_month':
                return [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()];
            case 'custom':
                return [$request->input('from'), $request->input('to')];
            default:
                return [null, null];
        }
    }
}
