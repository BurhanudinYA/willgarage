<?php

namespace App\Services;

use App\Models\ServiceAppointment;
use App\Models\ServiceDetail;
use Illuminate\Support\Facades\DB;

class ServiceAppointmentService
{
    public function getKanbanBoardData(string $role = 'admin', ?int $userId = null): array
    {
        $query = ServiceAppointment::with(['vehicle.user', 'mechanic', 'serviceDetails.service'])
            ->orderBy('booking_date', 'asc');

        if ($role === 'mechanic' && $userId) {
            $query->where('mechanic_id', $userId);
        } elseif ($role === 'customer' && $userId) {
            $query->whereHas('vehicle', fn ($q) => $q->where('user_id', $userId));
        }

        $appointments = $query->get();

        return [
            'menunggu'   => $appointments->where('status', ServiceAppointment::STATUS_MENUNGGU),
            'dikerjakan' => $appointments->where('status', ServiceAppointment::STATUS_DIKERJAKAN),
            'selesai'    => $appointments->where('status', ServiceAppointment::STATUS_SELESAI),
        ];
    }

    public function createAppointment(array $data): ServiceAppointment
    {
        return DB::transaction(function () use ($data) {
            $appointment = ServiceAppointment::create([
                'vehicle_id'   => $data['vehicle_id'],
                'mechanic_id'  => $data['mechanic_id'] ?? null,
                'booking_date' => $data['booking_date'],
                'status'       => ServiceAppointment::STATUS_MENUNGGU,
            ]);

            if (!empty($data['service_id'])) {
                ServiceDetail::create([
                    'appointment_id' => $appointment->appointment_id,
                    'service_id'     => $data['service_id'],
                    'quantity'       => 1,
                    'subtotal'       => 0,
                ]);
            }

            return $appointment;
        });
    }

    public function updateStatus(ServiceAppointment $appointment, string $status): ServiceAppointment
    {
        $appointment->update(['status' => $status]);
        return $appointment;
    }
}
