<?php

namespace App\Services;

use App\Models\Service;
use App\Models\ServiceAppointment;
use App\Models\ServiceDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceAppointmentService
{
    public function getBoardData(): array
    {
        $appointments = ServiceAppointment::with(['vehicle.user', 'mechanic', 'serviceDetails.service'])
            ->where('status', '!=', ServiceAppointment::STATUS_BATAL)
            ->orderBy('booking_date', 'asc')
            ->get();

        return [
            'menunggu' => $appointments->where('status', ServiceAppointment::STATUS_MENUNGGU),
            'dikerjakan' => $appointments->where('status', ServiceAppointment::STATUS_DIKERJAKAN),
            'selesai' => $appointments->where('status', ServiceAppointment::STATUS_SELESAI),
        ];
    }

    public function createAppointment(array $data): ServiceAppointment
    {
        return DB::transaction(function () use ($data) {
            $appointment = ServiceAppointment::create([
                'vehicle_id' => $data['vehicle_id'],
                'service_advisor_id' => Auth::id(),
                'mechanic_id' => $data['mechanic_id'] ?? null,
                'booking_date' => $data['booking_date'],
                'status' => ServiceAppointment::STATUS_MENUNGGU,
            ]);

            if (!empty($data['service_id'])) {
                $service = Service::find($data['service_id']);
                ServiceDetail::create([
                    'appointment_id' => $appointment->appointment_id,
                    'service_id' => $data['service_id'],
                    'quantity' => 1,
                    'subtotal' => $service ? $service->price : 0,
                ]);
            }

            return $appointment;
        });
    }

    public function updateStatus(ServiceAppointment $appointment, array $data): ServiceAppointment
    {
        return DB::transaction(function () use ($appointment, $data) {
            $updateData = ['status' => $data['status']];

            if (!empty($data['mechanic_id'])) {
                $updateData['mechanic_id'] = $data['mechanic_id'];
            }

            $appointment->update($updateData);

            return $appointment;
        });
    }
}