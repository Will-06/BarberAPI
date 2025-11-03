<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ScheduleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $query = Schedule::with('admin');

        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }

        $schedules = $query->orderBy('created_at', 'desc')
                          ->paginate($request->get('per_page', 10));

        return response()->json($schedules);
    }

    public function active()
    {
        $schedule = Schedule::with('admin')
            ->active()
            ->latest()
            ->first();

        return response()->json($schedule);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], Response::HTTP_FORBIDDEN);
        }

        $request->validate([
            'image_url' => 'required|url|max:500',
            'is_active' => 'boolean',
        ]);

        if ($request->boolean('is_active', false)) {
            Schedule::where('is_active', true)->update(['is_active' => false]);
        }

        $schedule = $user->schedules()->create([
            'image_url' => $request->image_url,
            'is_active' => $request->boolean('is_active', false),
        ]);

        $schedule->load('admin');

        return response()->json($schedule, Response::HTTP_CREATED);
    }

    public function show(Schedule $schedule)
    {
        $schedule->load('admin');

        return response()->json($schedule);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $user = $request->user();
        if (!$user->isAdmin() || $user->id !== $schedule->admin_id) {
            return response()->json([
                'message' => 'No autorizado'
            ], Response::HTTP_FORBIDDEN);
        }

        $request->validate([
            'image_url' => 'sometimes|required|url|max:500',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($request->has('is_active') && $request->boolean('is_active')) {
            Schedule::where('is_active', true)
                   ->where('id', '!=', $schedule->id)
                   ->update(['is_active' => false]);
        }

        $schedule->update($request->only(['image_url', 'is_active']));

        $schedule->load('admin');

        return response()->json($schedule);
    }

    public function destroy(Schedule $schedule, Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin() || $user->id !== $schedule->admin_id) {
            return response()->json([
                'message' => 'No autorizado'
            ], Response::HTTP_FORBIDDEN);
        }

        $schedule->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function activate(Schedule $schedule, Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], Response::HTTP_FORBIDDEN);
        }

        Schedule::where('is_active', true)->update(['is_active' => false]);

        $schedule->activate();

        return response()->json([
            'message' => 'Horario activado',
            'schedule' => $schedule->load('admin')
        ]);
    }

    public function deactivate(Schedule $schedule, Request $request)
    {
        $user = $request->user();
        if (!$user->isAdmin()) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol de administrador'
            ], Response::HTTP_FORBIDDEN);
        }

        $schedule->deactivate();

        return response()->json([
            'message' => 'Horario desactivado',
            'schedule' => $schedule->load('admin')
        ]);
    }
}
