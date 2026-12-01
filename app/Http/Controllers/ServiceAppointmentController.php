<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceAppointmentRequest;
use App\Http\Requests\UpdateAppointmentStatusRequest;
use App\Models\Service;
use App\Models\ServiceAppointment;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ServiceAppointmentService;

class ServiceAppointmentController extends Controller
{
    public function __construct(protected ServiceAppointmentService $appointmentService)
    {
    }

    public function index()
    {
        $board = $this->appointmentService->getBoardData();
        $vehicles = Vehicle::with('user')->get();
        $mechanics = User::where('role', User::ROLE_MECHANIC)->get();
        $services = Service::all();

        return view('service-appointments.index', [
            'menunggu' => $board['menunggu'],
            'dikerjakan' => $board['dikerjakan'],
            'selesai' => $board['selesai'],
            'vehicles' => $vehicles,
            'mechanics' => $mechanics,
            'services' => $services,
        ]);
    }

    public function store(StoreServiceAppointmentRequest $request)
    {
        $this->appointmentService->createAppointment($request->validated());
        return redirect()->route('appointments.index')->with('success', 'Jadwal service berhasil ditambahkan.');
    }

    public function updateStatus(UpdateAppointmentStatusRequest $request, ServiceAppointment $appointment)
    {
        $this->appointmentService->updateStatus($appointment, $request->validated());
        return redirect()->route('appointments.index')->with('success', 'Status pengerjaan berhasil diperbarui.');
    }
}