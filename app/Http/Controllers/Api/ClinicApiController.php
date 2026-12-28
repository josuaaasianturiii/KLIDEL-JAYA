<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Queue;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ClinicApiController extends Controller
{
    /**
     * Health check & clinic API summary.
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => 'Klinik Maristella REST API v1',
            'timestamp' => now()->toIso8601String(),
            'summary' => [
                'polis_count' => Poli::count(),
                'doctors_count' => Doctor::count(),
                'today_queues_count' => Queue::whereDate('queue_date', Carbon::today())->count(),
            ],
        ]);
    }

    /**
     * List all poliklinik departments with doctor counts.
     */
    public function polis(): JsonResponse
    {
        $polis = Poli::withCount('doctors')->orderBy('id')->get();

        return response()->json([
            'success' => true,
            'data' => $polis->map(fn (Poli $poli) => [
                'id' => $poli->id,
                'nama_poli' => $poli->nama_poli,
                'name_en' => $poli->name_en,
                'slug' => $poli->slug,
                'deskripsi' => $poli->deskripsi,
                'doctors_count' => $poli->doctors_count,
            ]),
        ]);
    }

    /**
     * List doctors with optional poli_id or keyword filter.
     */
    public function doctors(Request $request): JsonResponse
    {
        $query = Doctor::with('poli')->orderBy('id');

        if ($request->filled('poli_id')) {
            $query->where('poli_id', (int) $request->input('poli_id'));
        }

        if ($request->filled('q')) {
            $keyword = trim((string) $request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_dokter', 'like', "%{$keyword}%")
                    ->orWhere('spesialisasi', 'like', "%{$keyword}%");
            });
        }

        $doctors = $query->get();

        return response()->json([
            'success' => true,
            'data' => $doctors->map(fn (Doctor $doc) => [
                'id' => $doc->id,
                'nama_dokter' => $doc->nama_dokter,
                'spesialisasi' => $doc->spesialisasi,
                'poli' => $doc->poli ? [
                    'id' => $doc->poli->id,
                    'nama_poli' => $doc->poli->nama_poli,
                ] : null,
                'price' => 'Rp '.number_format((float) $doc->price_num, 0, ',', '.'),
                'price_num' => (float) $doc->price_num,
                'availability' => $doc->availability,
                'experience' => $doc->experience,
            ]),
        ]);
    }

    /**
     * Get today's live clinic queues, optionally filtered by doctor_id or status.
     */
    public function todayQueues(Request $request): JsonResponse
    {
        $today = Carbon::today()->toDateString();

        $query = Queue::with(['booking.patient', 'booking.doctor.poli'])
            ->whereDate('queue_date', $today)
            ->orderBy('id');

        if ($request->filled('doctor_id')) {
            $doctorId = (int) $request->input('doctor_id');
            $query->whereHas('booking', fn ($q) => $q->where('doctor_id', $doctorId));
        }

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        $queues = $query->get();

        return response()->json([
            'success' => true,
            'date' => $today,
            'counts' => [
                'total' => $queues->count(),
                'waiting' => $queues->where('status', 'waiting')->count(),
                'in_progress' => $queues->where('status', 'in_progress')->count(),
                'completed' => $queues->where('status', 'completed')->count(),
            ],
            'data' => $queues->map(fn (Queue $queue) => [
                'queue_number' => $queue->queue_number,
                'status' => $queue->status,
                'time_slot' => $queue->time_slot,
                'booking_code' => $queue->booking?->booking_code,
                'doctor_name' => $queue->booking?->doctor?->nama_dokter,
                'poli_name' => $queue->booking?->doctor?->poli?->nama_poli,
                'patient_name' => $queue->booking?->patient?->full_name,
            ]),
        ]);
    }

    /**
     * Create a new booking via REST API (enforces H-0 clinic queue & H-3 hourly rules).
     */
    public function storeBooking(Request $request, BookingService $bookingService): JsonResponse
    {
        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'symptoms' => ['required', 'string'],
            'duration' => ['nullable', 'string'],
            'severity' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'doctor_id' => ['nullable', 'integer', 'exists:doctors,id'],
            'auto_match_doctor' => ['nullable', 'boolean'],
            'booking_date' => ['nullable', 'date'],
            'booking_time' => ['nullable', 'string'],
            'jam_mulai' => ['nullable', 'string'],
            'jam_selesai' => ['nullable', 'string'],
        ]);

        $booking = $bookingService->createBooking($validated, $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat.',
            'data' => [
                'booking_code' => $booking->booking_code,
                'booking_date' => Carbon::parse($booking->booking_date)->toDateString(),
                'booking_time' => $booking->booking_time,
                'queue_number' => $booking->queue?->queue_number,
                'status' => $booking->status,
                'doctor' => $booking->doctor?->nama_dokter,
                'poli' => $booking->doctor?->poli?->nama_poli,
            ],
        ], 201);
    }

    /**
     * Look up booking & queue status by booking_code.
     */
    public function showBooking(string $bookingCode): JsonResponse
    {
        $booking = Booking::with(['patient', 'doctor.poli', 'queue', 'medicalRecord'])
            ->where('booking_code', $bookingCode)
            ->first();

        if (! $booking) {
            return response()->json([
                'success' => false,
                'message' => 'Kode booking tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'booking_code' => $booking->booking_code,
                'booking_date' => Carbon::parse($booking->booking_date)->toDateString(),
                'booking_time' => $booking->booking_time,
                'status' => $booking->status,
                'payment_status' => $booking->payment_status,
                'total_amount' => (float) $booking->total_amount,
                'queue_number' => $booking->queue?->queue_number,
                'queue_status' => $booking->queue?->status,
                'doctor_name' => $booking->doctor?->nama_dokter,
                'poli_name' => $booking->doctor?->poli?->nama_poli,
                'patient_name' => $booking->patient?->full_name,
                'has_medical_record' => (bool) $booking->medicalRecord,
            ],
        ]);
    }

    /**
     * Search ICD-10 diagnosis codes via NLM Clinical Tables API with local clinic fallback.
     */
    public function searchIcd10(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));
        if (mb_strlen($keyword) < 2) {
            return response()->json([
                'success' => true,
                'source' => 'none',
                'data' => [],
            ]);
        }

        $cacheKey = 'icd10_search_'.md5(mb_strtolower($keyword));

        $result = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($keyword) {
            $localItems = $this->localIcd10Fallback($keyword);

            if (! app()->runningUnitTests()) {
                try {
                    $response = Http::timeout(3)
                        ->acceptJson()
                        ->get('https://clinicaltables.nlm.nih.gov/api/icd10cm/v3/search', [
                            'sf' => 'code,name',
                            'terms' => $keyword,
                            'maxList' => 8,
                        ]);

                    if ($response->successful()) {
                        $payload = $response->json();
                        $rows = $payload[3] ?? [];
                        if (is_array($rows) && count($rows) > 0) {
                            $apiItems = [];
                            foreach ($rows as $row) {
                                if (isset($row[0], $row[1])) {
                                    $apiItems[] = [
                                        'code' => (string) $row[0],
                                        'name' => (string) $row[1],
                                        'label' => $row[0].' - '.$row[1],
                                    ];
                                }
                            }

                            if (count($apiItems) > 0) {
                                return [
                                    'source' => 'nlm_icd10_api',
                                    'data' => $apiItems,
                                ];
                            }
                        }
                    }
                } catch (\Throwable) {
                    // Fall back to curated local ICD-10 dictionary when offline/unavailable
                }
            }

            return [
                'source' => 'local_fallback',
                'data' => $localItems,
            ];
        });

        return response()->json([
            'success' => true,
            'source' => $result['source'],
            'data' => $result['data'],
        ]);
    }

    /**
     * Get Indonesian provinces from EMSIFA API with local fallback.
     */
    public function provinces(): JsonResponse
    {
        return $this->fetchWilayah(
            'wilayah_provinces',
            'https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json',
            [
                ['id' => '31', 'name' => 'DKI JAKARTA'],
                ['id' => '32', 'name' => 'JAWA BARAT'],
                ['id' => '33', 'name' => 'JAWA TENGAH'],
                ['id' => '35', 'name' => 'JAWA TIMUR'],
                ['id' => '36', 'name' => 'BANTEN'],
                ['id' => '12', 'name' => 'SUMATERA UTARA'],
            ]
        );
    }

    /**
     * Get regencies/cities for a province from EMSIFA API.
     */
    public function regencies(string $provinceId): JsonResponse
    {
        $cleanId = preg_replace('/[^0-9]/', '', $provinceId);

        return $this->fetchWilayah(
            "wilayah_regencies_{$cleanId}",
            "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$cleanId}.json",
            match ($cleanId) {
                '31' => [
                    ['id' => '3171', 'province_id' => '31', 'name' => 'KOTA JAKARTA SELATAN'],
                    ['id' => '3173', 'province_id' => '31', 'name' => 'KOTA JAKARTA PUSAT'],
                    ['id' => '3174', 'province_id' => '31', 'name' => 'KOTA JAKARTA BARAT'],
                ],
                '32' => [
                    ['id' => '3273', 'province_id' => '32', 'name' => 'KOTA BANDUNG'],
                    ['id' => '3276', 'province_id' => '32', 'name' => 'KOTA DEPOK'],
                ],
                default => [
                    ['id' => $cleanId.'01', 'province_id' => $cleanId, 'name' => 'KABUPATEN / KOTA UTAMA'],
                ],
            }
        );
    }

    /**
     * Get districts for a regency from EMSIFA API.
     */
    public function districts(string $regencyId): JsonResponse
    {
        $cleanId = preg_replace('/[^0-9]/', '', $regencyId);

        return $this->fetchWilayah(
            "wilayah_districts_{$cleanId}",
            "https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$cleanId}.json",
            [
                ['id' => $cleanId.'010', 'regency_id' => $cleanId, 'name' => 'KECAMATAN PUSAT'],
            ]
        );
    }

    /**
     * Get villages for a district from EMSIFA API.
     */
    public function villages(string $districtId): JsonResponse
    {
        $cleanId = preg_replace('/[^0-9]/', '', $districtId);

        return $this->fetchWilayah(
            "wilayah_villages_{$cleanId}",
            "https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$cleanId}.json",
            [
                ['id' => $cleanId.'001', 'district_id' => $cleanId, 'name' => 'KELURAHAN UTAMA'],
            ]
        );
    }

    /**
     * Fetch & cache EMSIFA Wilayah Indonesia endpoint with graceful fallback.
     *
     * @param  array<int, array<string, string>>  $fallback
     */
    private function fetchWilayah(string $cacheKey, string $url, array $fallback): JsonResponse
    {
        $result = Cache::remember($cacheKey, now()->addHours(24), function () use ($url, $fallback) {
            if (! app()->runningUnitTests()) {
                try {
                    $response = Http::timeout(4)->acceptJson()->get($url);
                    if ($response->successful()) {
                        $items = $response->json();
                        if (is_array($items) && count($items) > 0) {
                            return [
                                'source' => 'emsifa_api',
                                'data' => $items,
                            ];
                        }
                    }
                } catch (\Throwable) {
                    // Fallback to local list if EMSIFA is unreachable
                }
            }

            return [
                'source' => 'local_fallback',
                'data' => $fallback,
            ];
        });

        return response()->json([
            'success' => true,
            'source' => $result['source'],
            'data' => $result['data'],
        ]);
    }

    /**
     * Curated local ICD-10 fallback dictionary (supports common Indonesian & English search terms).
     *
     * @return array<int, array{code: string, name: string, label: string}>
     */
    private function localIcd10Fallback(string $keyword): array
    {
        $catalog = [
            ['code' => 'G43.1', 'name' => 'Migraine with aura (Migrain)', 'keywords' => 'migrain migraine sakit kepala'],
            ['code' => 'G43.9', 'name' => 'Migraine, unspecified (Sakit kepala migrain)', 'keywords' => 'migrain migraine sakit kepala'],
            ['code' => 'R42', 'name' => 'Dizziness and giddiness (Pusing / Vertigo)', 'keywords' => 'pusing vertigo puyeng'],
            ['code' => 'I10', 'name' => 'Essential (primary) hypertension (Hipertensi / Darah Tinggi)', 'keywords' => 'hipertensi darah tinggi tensi'],
            ['code' => 'I20.9', 'name' => 'Angina pectoris, unspecified (Nyeri dada)', 'keywords' => 'nyeri dada angina jantung sesak'],
            ['code' => 'R06.0', 'name' => 'Dyspnea (Sesak napas)', 'keywords' => 'sesak napas asma'],
            ['code' => 'J06.9', 'name' => 'Acute upper respiratory infection (ISPA / Batuk Pilek)', 'keywords' => 'ispa batuk pilek flu demam'],
            ['code' => 'K29.7', 'name' => 'Gastritis, unspecified (Maag / Asam lambung)', 'keywords' => 'maag gastritis lambung mual'],
            ['code' => 'M54.5', 'name' => 'Low back pain (Nyeri pinggang / Punggung bawah)', 'keywords' => 'nyeri pinggang punggung keseleo ortopedi'],
            ['code' => 'M17.9', 'name' => 'Osteoarthritis of knee, unspecified (Nyeri sendi lutut)', 'keywords' => 'nyeri sendi lutut asam urat'],
            ['code' => 'R50.9', 'name' => 'Fever, unspecified (Demam)', 'keywords' => 'demam panas'],
            ['code' => 'G47.0', 'name' => 'Insomnia (Gangguan sulit tidur)', 'keywords' => 'insomnia susah tidur saraf'],
        ];

        $needle = mb_strtolower($keyword);
        $matches = [];

        foreach ($catalog as $item) {
            $haystack = mb_strtolower($item['code'].' '.$item['name'].' '.$item['keywords']);
            if (str_contains($haystack, $needle)) {
                $matches[] = [
                    'code' => $item['code'],
                    'name' => $item['name'],
                    'label' => $item['code'].' - '.$item['name'],
                ];
            }
        }

        return array_slice($matches, 0, 8);
    }
}
