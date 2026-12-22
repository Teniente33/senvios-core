<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AdminAnnouncementController extends Controller
{
    public function index()
    {
        return view('admin.announcements', [
            'announcements' => Announcement::latest()->get(),
            'types' => Announcement::TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:500'],
            'type' => ['required', 'string', 'in:'.implode(',', array_keys(Announcement::TYPES))],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => array_values(array_filter([
                'nullable',
                'date',
                $request->filled('starts_at') ? 'after:starts_at' : null,
            ])),
        ], [
            'ends_at.after' => 'La vigencia debe terminar después de la fecha de inicio.',
        ]);

        $data['is_active'] = true;

        Announcement::create($data);

        return back()->with('status', 'Anuncio publicado en Inicio.');
    }

    public function toggle(Announcement $announcement)
    {
        $announcement->update(['is_active' => ! $announcement->is_active]);

        return back()->with('status', 'Anuncio '.($announcement->is_active ? 'activado.' : 'desactivado.'));
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('status', 'Anuncio eliminado.');
    }
}
