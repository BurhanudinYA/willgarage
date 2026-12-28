<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceAppointmentRequest;
use App\Http\Requests\UpdateAppointmentStatusRequest;
use App\Models\Service;
use App\Models\ServiceAppointment;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ServiceAppointmentService;
use Illuminate\Http\Request;

class ServiceAppointmentController extends Controller
{
    public function __construct(protected ServiceAppointmentService $appointmentService)
    {
    }

    public function index(Request $request)
    {
        $activeRole = $request->query('role')
            ?? session('active_role')
            ?? ($request->user()->role ?? 'admin');

        $board = $this->appointmentService->getKanbanBoardData($activeRole, $request->user()?->user_id);

        $vehicles = ($activeRole === 'customer' && $request->user())
            ? Vehicle::with('user')->where('user_id', $request->user()->user_id)->get()
            : Vehicle::with('user')->get();

        $services  = Service::all();
        $mechanics = User::where('role', 'mechanic')->get();

        return view('service-appointments.index', [
            'menunggu'   => $board['menunggu'],
            'dikerjakan' => $board['dikerjakan'],
            'selesai'    => $board['selesai'],
            'vehicles'   => $vehicles,
            'services'   => $services,
            'mechanics'  => $mechanics,
            'activeRole' => $activeRole,
        ]);
    }

    public function store(StoreServiceAppointmentRequest $request)
    {
        $this->appointmentService->createAppointment($request->validated());

        return redirect()->route('appointments.index')
            ->with('success', 'Jadwal service berhasil ditambahkan ke antrean.');
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, ServiceAppointment $appointment)
    {
        $this->appointmentService->updateStatus($appointment, $request->validated()['status']);

        return redirect()->route('appointments.index')
            ->with('success', 'Status pengerjaan service berhasil diperbarui.');
    }
}