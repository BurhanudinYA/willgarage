<?php

namespace App\Services;

use App\Models\ServiceAppointment;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class HomepageService
{
    public const TOTAL_PITS = 4;

    public function getDashboardData(string $role): array
    {
        $currentUser = $this->resolveActiveUser($role);
        $activePitRows = $this->getActivePitWorkshopRows();
        $pitReadyCount = max(0, self::TOTAL_PITS - $activePitRows->count());

        return match ($role) {
            'service_advisor' => $this->buildServiceAdvisorDashboard(
                $currentUser,
                $activePitRows,
                $pitReadyCount
            ),
            'mechanic' => $this->buildMechanicDashboard(
                $currentUser,
                $activePitRows,
                $pitReadyCount
            ),
            'customer' => $this->buildCustomerDashboard(
                $currentUser,
                $pitReadyCount
            ),
            default => $this->buildAdminDashboard(
                $currentUser,
                $activePitRows,
                $pitReadyCount
            ),
        };
    }

    private function resolveActiveUser(string $role): ?User
    {
        $authUser = Auth::user();

        if ($authUser instanceof User && $authUser->role === $role) {
            return $authUser;
        }

        return User::where('role', $role)->orderBy('user_id')->first();
    }

    private function buildAdminDashboard(?User $user, Collection $activePitRows, int $pitReadyCount): array
    {
        $today = Carbon::today('Asia/Jakarta');
        $startOfMonth = Carbon::now('Asia/Jakarta')->startOfMonth();
        $endOfMonth = Carbon::now('Asia/Jakarta')->endOfMonth();

        $totalVehicles = Vehicle::count();
        $todayBookings = ServiceAppointment::whereDate('booking_date', $today)->count();
        $todayTransactions = Transaction::whereDate('created_at', $today)->count();
        $monthlyRevenue = (float) Transaction::where('payment_status', 'Lunas')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('grand_total');

        $pendingQueueCount = ServiceAppointment::whereIn('status', ['Menunggu', 'Sedang Dikerjakan'])->count();
        $firstName = $this->extractFirstName($user?->name ?? 'Wildan');

        return [
            'badge' => 'Overview Bengkel Hari Ini',
            'greeting' => 'Welcome Back Again, ' . $firstName,
            'subtitle' => 'Ada ' . $pendingQueueCount . ' antrean service menunggu pengerjaan',
            'actions' => [
                [
                    'label' => 'Transaksi Baru',
                    'icon' => 'plus',
                    'url' => Route::has('cashier.index') ? route('cashier.index') : '#transaksi-baru',
                ],
                [
                    'label' => 'Booking Service',
                    'icon' => 'calendar',
                    'url' => Route::has('appointments.index') ? route('appointments.index') : '#booking-service',
                ],
            ],
            'stats' => [
                ['label' => 'Total Kendaraan', 'value' => number_format($totalVehicles, 0, ',', '.'), 'icon' => 'car', 'is_currency' => false],
                ['label' => 'Booking Hari Ini', 'value' => (string) $todayBookings, 'icon' => 'calendar', 'is_currency' => false],
                ['label' => 'Transaksi Hari Ini', 'value' => (string) $todayTransactions, 'icon' => null, 'is_currency' => false],
                ['label' => 'Pendapatan Bulan ini', 'value' => $this->formatRupiah($monthlyRevenue), 'icon' => null, 'is_currency' => true],
            ],
            'middle_type' => 'revenue_chart',
            'middle_title' => 'Grafik Pendapatan Mingguan',
            'chart_bars' => $this->getWeeklyRevenueChart(),
            'pit_ready' => $pitReadyCount,
            'table_title' => 'Pit Workshop',
            'table_rows' => $activePitRows->values()->all(),
        ];
    }

    private function buildServiceAdvisorDashboard(?User $user, Collection $activePitRows, int $pitReadyCount): array
    {
        $today = Carbon::today('Asia/Jakarta');

        $totalVehicles = Vehicle::count();
        $todayBookings = ServiceAppointment::whereDate('booking_date', $today)->count();
        $todayTransactions = Transaction::whereDate('created_at', $today)->count();
        $waitingVerification = ServiceAppointment::where('status', 'Menunggu')->count();

        $readyForCheckout = ServiceAppointment::where('status', 'Selesai')
            ->whereDoesntHave('transaction', function ($query) {
                $query->where('payment_status', 'Lunas');
            })
            ->count();

        $totalQueue = $waitingVerification + $activePitRows->count();
        $firstName = $this->extractFirstName($user?->name ?? 'Rio');

        return [
            'badge' => 'Operasional Bengkel Hari Ini',
            'greeting' => 'Welcome Back Again, ' . $firstName,
            'subtitle' => 'Ada ' . $totalQueue . ' antrean service menunggu verifikasi & penugasan mekanik',
            'actions' => [
                [
                    'label' => 'Transaksi Baru',
                    'icon' => 'plus',
                    'url' => Route::has('cashier.index') ? route('cashier.index') : '#transaksi-baru',
                ],
                [
                    'label' => 'Booking Service',
                    'icon' => 'calendar',
                    'url' => Route::has('appointments.index') ? route('appointments.index') : '#booking-service',
                ],
            ],
            'stats' => [
                ['label' => 'Total Kendaraan', 'value' => number_format($totalVehicles, 0, ',', '.'), 'icon' => 'car', 'is_currency' => false],
                ['label' => 'Booking Hari Ini', 'value' => (string) $todayBookings, 'icon' => 'calendar', 'is_currency' => false],
                ['label' => 'Transaksi Hari Ini', 'value' => (string) $todayTransactions, 'icon' => null, 'is_currency' => false],
                ['label' => 'Menunggu Verifikasi', 'value' => (string) $waitingVerification, 'icon' => null, 'is_currency' => false],
            ],
            'middle_type' => 'operational_list',
            'middle_title' => 'Antrean Operasional Service Advisor',
            'operational_items' => [
                [
                    'title' => 'Verifikasi Booking Masuk',
                    'desc' => $waitingVerification . ' kendaraan menunggu konfirmasi jadwal & penugasan mekanik',
                    'badge' => $waitingVerification . ' Menunggu',
                ],
                [
                    'title' => 'Penugasan Mekanik & Pit',
                    'desc' => $activePitRows->count() . ' dari ' . self::TOTAL_PITS . ' pit aktif terisi, ' . $pitReadyCount . ' pit siap digunakan',
                    'badge' => $activePitRows->count() . ' Pit Aktif',
                ],
                [
                    'title' => 'Siap Checkout Kasir',
                    'desc' => $readyForCheckout . ' kendaraan selesai dikerjakan dan menunggu pembayaran/nota',
                    'badge' => $readyForCheckout . ' Siap Bayar',
                ],
            ],
            'pit_ready' => $pitReadyCount,
            'table_title' => 'Pit Workshop',
            'table_rows' => $activePitRows->values()->all(),
        ];
    }

    private function buildMechanicDashboard(?User $user, Collection $activePitRows, int $pitReadyCount): array
    {
        $today = Carbon::today('Asia/Jakarta');
        $mechanicId = $user?->user_id;

        $myAppointments = ServiceAppointment::with(['vehicle.user', 'details.service'])
            ->when($mechanicId, fn ($q) => $q->where('mechanic_id', $mechanicId))
            ->whereIn('status', ['Menunggu', 'Sedang Dikerjakan'])
            ->orderByRaw("FIELD(status, 'Sedang Dikerjakan', 'Menunggu')")
            ->orderBy('booking_date')
            ->get();

        $inProgressCount = $myAppointments->where('status', 'Sedang Dikerjakan')->count();
        $completedTodayCount = ServiceAppointment::when($mechanicId, fn ($q) => $q->where('mechanic_id', $mechanicId))
            ->where('status', 'Selesai')
            ->whereDate('updated_at', $today)
            ->count();

        $assignedPit = $activePitRows->firstWhere('mechanic_id', $mechanicId)['pit_no'] ?? '-';

        $operationalItems = $myAppointments->take(3)->map(function (ServiceAppointment $appointment) use ($activePitRows) {
            $pitMatch = $activePitRows->firstWhere('appointment_id', $appointment->appointment_id);
            $prefix = $pitMatch ? $pitMatch['pit_no'] . ' • ' : 'Antrean • ';
            $vehicleName = $appointment->vehicle?->brand_and_model ?? 'Kendaraan';
            $plate = $appointment->vehicle?->license_plate ?? '-';

            $serviceNames = $appointment->details
                ->pluck('service.service_name')
                ->filter()
                ->implode(', ');

            $description = $serviceNames !== ''
                ? $serviceNames
                : 'Pemeriksaan & servis kendaraan terjadwal';

            return [
                'title' => $prefix . $vehicleName . ' (' . $plate . ')',
                'desc' => $description,
                'badge' => $appointment->status,
            ];
        })->values()->all();

        if (empty($operationalItems)) {
            $operationalItems[] = [
                'title' => 'Belum Ada Work Order Aktif',
                'desc' => 'Semua pekerjaan yang ditugaskan kepada kamu sudah selesai dikerjakan.',
                'badge' => 'Standby',
            ];
        }

        $firstName = $this->extractFirstName($user?->name ?? 'Bilal');

        return [
            'badge' => 'Antrean Kerja Mekanik',
            'greeting' => 'Welcome Back Again, ' . $firstName,
            'subtitle' => 'Kamu memiliki ' . $myAppointments->count() . ' kendaraan dalam antrean pengerjaan hari ini',
            'actions' => [
                [
                    'label' => 'Jadwal Tugas Saya',
                    'icon' => 'calendar',
                    'url' => Route::has('appointments.index') ? route('appointments.index') : '#jadwal-tugas',
                ],
            ],
            'stats' => [
                ['label' => 'Tugas Aktif', 'value' => (string) $myAppointments->count(), 'icon' => 'car', 'is_currency' => false],
                ['label' => 'Sedang Dikerjakan', 'value' => (string) $inProgressCount, 'icon' => 'calendar', 'is_currency' => false],
                ['label' => 'Selesai Hari Ini', 'value' => (string) $completedTodayCount, 'icon' => null, 'is_currency' => false],
                ['label' => 'Pit Bertugas', 'value' => $assignedPit, 'icon' => null, 'is_currency' => false],
            ],
            'middle_type' => 'operational_list',
            'middle_title' => 'Detail Work Order Aktif Saya',
            'operational_items' => $operationalItems,
            'pit_ready' => $pitReadyCount,
            'table_title' => 'Pit Workshop',
            'table_rows' => $activePitRows->values()->all(),
        ];
    }

    private function buildCustomerDashboard(?User $user, int $pitReadyCount): array
    {
        $customerId = $user?->user_id;

        $myVehicleCount = Vehicle::when($customerId, fn ($q) => $q->where('user_id', $customerId))->count();

        $myAppointments = ServiceAppointment::with(['vehicle.user', 'mechanic', 'details.service', 'transaction'])
            ->whereHas('vehicle', function ($query) use ($customerId) {
                if ($customerId) {
                    $query->where('user_id', $customerId);
                }
            })
            ->orderByDesc('booking_date')
            ->get();

        $activeAppointments = $myAppointments->whereIn('status', ['Menunggu', 'Sedang Dikerjakan']);
        $completedCount = $myAppointments->where('status', 'Selesai')->count();

        $primaryActive = $activeAppointments->first();
        $activeEstimatedCost = $primaryActive
            ? (float) ($primaryActive->transaction?->grand_total ?? $primaryActive->details->sum('subtotal'))
            : 0;

        $activePitRows = $this->getActivePitWorkshopRows();
        $customerTableRows = $myAppointments->take(5)->map(function (ServiceAppointment $appointment) use ($activePitRows) {
            $pitMatch = $activePitRows->firstWhere('appointment_id', $appointment->appointment_id);

            return [
                'pit_no' => $pitMatch['pit_no'] ?? '-',
                'license_plate' => $appointment->vehicle?->license_plate ?? '-',
                'vehicle' => $appointment->vehicle?->brand_and_model ?? '-',
                'owner' => $appointment->vehicle?->user?->name ?? '-',
                'mechanic' => $appointment->mechanic?->name ?? 'Menunggu Penugasan',
                'status' => $appointment->status,
            ];
        })->values()->all();

        $operationalItems = [];
        if ($primaryActive) {
            $pitMatch = $activePitRows->firstWhere('appointment_id', $primaryActive->appointment_id);
            $pitLabel = $pitMatch ? ' di Pit ' . $pitMatch['pit_no'] : '';
            $mechanicLabel = $primaryActive->mechanic?->name ?? 'Tim Mekanik WillGarage';

            $serviceNames = $primaryActive->details
                ->pluck('service.service_name')
                ->filter()
                ->implode(', ');
            $serviceLabel = $serviceNames !== '' ? $serviceNames : 'Servis Berkala';

            $operationalItems[] = [
                'title' => ($primaryActive->vehicle?->brand_and_model ?? 'Kendaraan') . ' (' . ($primaryActive->vehicle?->license_plate ?? '-') . ')',
                'desc' => 'Ditangani oleh ' . $mechanicLabel . $pitLabel,
                'badge' => $primaryActive->status,
            ];
            $operationalItems[] = [
                'title' => 'Jadwal & Layanan Servis',
                'desc' => Carbon::parse($primaryActive->booking_date)->translatedFormat('d M Y, H:i') . ' WIB • ' . $serviceLabel,
                'badge' => 'Terjadwal',
            ];
        } else {
            $operationalItems[] = [
                'title' => 'Tidak Ada Servis Aktif',
                'desc' => 'Semua kendaraan kamu dalam kondisi prima. Buat jadwal booking kapan saja.',
                'badge' => 'Siap Jalan',
            ];
        }

        $subtitle = $primaryActive
            ? 'Kendaraan ' . ($primaryActive->vehicle?->brand_and_model ?? 'kamu') . ' berstatus ' . $primaryActive->status
            : 'Pantau jadwal perawatan dan riwayat servis kendaraan kamu di sini';

        $firstName = $this->extractFirstName($user?->name ?? 'Burhanudin');

        return [
            'badge' => 'Portal Pelanggan WillGarage',
            'greeting' => 'Welcome Back Again, ' . $firstName,
            'subtitle' => $subtitle,
            'actions' => [
                [
                    'label' => 'Booking Service',
                    'icon' => 'calendar',
                    'url' => Route::has('appointments.index') ? route('appointments.index') : '#booking-service',
                ],
            ],
            'stats' => [
                ['label' => 'Kendaraan Saya', 'value' => (string) $myVehicleCount, 'icon' => 'car', 'is_currency' => false],
                ['label' => 'Booking Aktif', 'value' => (string) $activeAppointments->count(), 'icon' => 'calendar', 'is_currency' => false],
                ['label' => 'Riwayat Servis', 'value' => (string) $completedCount, 'icon' => null, 'is_currency' => false],
                ['label' => 'Estimasi Biaya Aktif', 'value' => $this->formatRupiah($activeEstimatedCost), 'icon' => null, 'is_currency' => true],
            ],
            'middle_type' => 'operational_list',
            'middle_title' => 'Progres Servis Kendaraan Kamu',
            'operational_items' => $operationalItems,
            'pit_ready' => $pitReadyCount,
            'table_title' => 'Status Pengerjaan Kendaraan',
            'table_rows' => $customerTableRows,
        ];
    }

    private function getActivePitWorkshopRows(): Collection
    {
        $activeAppointments = ServiceAppointment::with(['vehicle.user', 'mechanic'])
            ->where('status', 'Sedang Dikerjakan')
            ->orderBy('booking_date')
            ->limit(self::TOTAL_PITS)
            ->get();

        return $activeAppointments->values()->map(function (ServiceAppointment $appointment, int $index) {
            return [
                'appointment_id' => $appointment->appointment_id,
                'mechanic_id' => $appointment->mechanic_id,
                'pit_no' => 'P-0' . ($index + 1),
                'license_plate' => $appointment->vehicle?->license_plate ?? '-',
                'vehicle' => $appointment->vehicle?->brand_and_model ?? '-',
                'owner' => $appointment->vehicle?->user?->name ?? '-',
                'mechanic' => $appointment->mechanic?->name ?? 'Belum Ditugaskan',
                'status' => $appointment->status,
            ];
        });
    }

    private function getWeeklyRevenueChart(): array
    {
        $startOfWeek = Carbon::now('Asia/Jakarta')->startOfWeek(Carbon::MONDAY);
        $endOfWeek = Carbon::now('Asia/Jakarta')->endOfWeek(Carbon::SUNDAY);

        $transactions = Transaction::where('payment_status', 'Lunas')
            ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
            ->get(['grand_total', 'created_at']);

        $dayNames = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jum\'at',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $dailyTotals = array_fill(1, 7, 0.0);

        foreach ($transactions as $transaction) {
            if ($transaction->created_at) {
                $dayIndex = Carbon::parse($transaction->created_at)->timezone('Asia/Jakarta')->dayOfWeekIso;
                $dailyTotals[$dayIndex] += (float) $transaction->grand_total;
            }
        }

        $maxTotal = max($dailyTotals) > 0 ? max($dailyTotals) : 1;
        $bars = [];

        foreach ($dayNames as $dayIndex => $dayLabel) {
            $amount = $dailyTotals[$dayIndex];
            $percentage = $amount > 0 ? max(10, (int) round(($amount / $maxTotal) * 100)) : 5;

            $bars[] = [
                'day' => $dayLabel,
                'percentage' => $percentage,
                'amount' => $this->formatRupiah($amount),
            ];
        }

        return $bars;
    }

    private function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    private function extractFirstName(string $fullName): string
    {
        $cleaned = preg_replace('/^(M\.|Ir\.|Dr\.|H\.)\s*/i', '', trim($fullName));
        $parts = explode(' ', $cleaned);

        return $parts[0] ?: $fullName;
    }
}
