<?php

namespace App\Http\Controllers;

use App\Models\ElectricityMonitoring;
use App\Models\ElectricityMonitoringBuffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ElectricityMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $search    = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate   = $request->get('end_date');
        $perPage   = $request->get('per_page', 10);
        $tab       = $request->get('tab', 'approved'); // 'approved' or 'buffer'

        // Data yang sudah approved
        $electricityData = ElectricityMonitoring::with('recorder')
            ->when($search, function ($query) use ($search) {
                return $query->search($search);
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->dateRange($startDate, $endDate);
            })
            ->orderBy('monitoring_date', 'desc')
            ->paginate($perPage);

        // Data buffer (draft & waiting approval)
        $bufferData = ElectricityMonitoringBuffer::with(['recorder', 'approver'])
            ->when($search, function ($query) use ($search) {
                return $query->where('keterangan', 'like', "%{$search}%")
                           ->orWhereHas('recorder', function($q) use ($search) {
                               $q->where('full_name', 'like', "%{$search}%");
                           });
            })
            ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                return $query->whereBetween('monitoring_date', [$startDate, $endDate]);
            })
            ->orderBy('monitoring_date', 'desc')
            ->orderBy('time_slot')
            ->paginate($perPage);

        $electricityData->getCollection()->transform(function ($item) {
            $item->formatted_date = $item->monitoring_date->format('Y-m-d');
            return $item;
        });

        $summary = $this->getMonitoringSummary();
        $bufferSummary = $this->getBufferSummary();

        return view('electricity-monitoring.index', compact(
            'electricityData',
            'bufferData',
            'search',
            'startDate',
            'endDate',
            'summary',
            'bufferSummary',
            'perPage',
            'tab'
        ));
    }
// App\Http\Controllers\ElectricityMonitoringController

// METHOD BARU: Simpan data ke buffer - REVISI LAGI
public function storeToBuffer(Request $request)
{
    $validated = $request->validate([
        'monitoring_date' => 'required|date',
        'time_slot' => 'required|in:06_today,18,22,06_tomorrow',
        'lbp' => 'nullable|numeric|min:0',
        'bp' => 'nullable|numeric|min:0',
        'kwh' => 'nullable|numeric|min:0',
        'kvarh' => 'nullable|numeric|min:0',
        'voltage_a' => 'nullable|numeric|min:0',
        'voltage_b' => 'nullable|numeric|min:0',
        'voltage_c' => 'nullable|numeric|min:0',
        'current_a' => 'nullable|numeric|min:0',
        'current_b' => 'nullable|numeric|min:0',
        'current_c' => 'nullable|numeric|min:0',
        'beban' => 'nullable|numeric|min:0',
        'pf' => 'nullable|numeric|min:0|max:1',
        'dbp' => 'nullable|numeric|min:0',
        'tdbp' => 'nullable|numeric|min:0',
        'keterangan' => 'nullable|string|max:255',
    ]);

    try {
        DB::beginTransaction();

        // Cek apakah sudah ada data untuk waktu yang sama
        $existingBuffer = ElectricityMonitoringBuffer::where('monitoring_date', $validated['monitoring_date'])
            ->where('time_slot', $validated['time_slot'])
            ->whereIn('status', ['draft', 'waiting_approval'])
            ->first();

        $isNewData = false;
        if ($existingBuffer) {
            // Update existing buffer data
            $existingBuffer->update($validated);
            $buffer = $existingBuffer;
            $message = 'Data monitoring berhasil diupdate di buffer.';
        } else {
            // Create new buffer data
            $validated['recorded_by'] = auth()->id();
            $validated['status'] = 'draft';
            $validated['operation_type'] = 'create';
            
            $buffer = ElectricityMonitoringBuffer::create($validated);
            $message = 'Data monitoring berhasil disimpan di buffer.';
            $isNewData = true;
        }

        // CEK APAKAH SEMUA TIME SLOT SUDAH TERISI
        $timeSlots = ['06_today', '18', '22', '06_tomorrow'];
        $filledSlots = ElectricityMonitoringBuffer::where('monitoring_date', $validated['monitoring_date'])
            ->whereIn('time_slot', $timeSlots)
            ->whereIn('status', ['draft', 'waiting_approval'])
            ->count();

        $isComplete = ($filledSlots === 4);
        $dataTransferred = false;

        if ($isComplete) {
            // Update semua data untuk tanggal tersebut menjadi waiting approval
            ElectricityMonitoringBuffer::where('monitoring_date', $validated['monitoring_date'])
                ->whereIn('time_slot', $timeSlots)
                ->whereIn('status', ['draft', 'waiting_approval'])
                ->update(['status' => 'waiting_approval']);
            
            $message .= ' Semua data sudah lengkap dan menunggu approval.';

            // ========== TRANSFER DATA OTOMATIS ==========
            // Transfer data 06_tomorrow ke 06_today untuk besok
            $transferResult = ElectricityMonitoringBuffer::transferTomorrowToNextDay($validated['monitoring_date']);
            
            if ($transferResult) {
                $nextDay = \Carbon\Carbon::parse($validated['monitoring_date'])->addDay()->format('Y-m-d');
                $message .= ' Data 06:00 besok telah ditransfer ke tanggal ' . $nextDay . ' (status: draft).';
                $dataTransferred = true;
                
                \Log::info('Data 06_tomorrow berhasil ditransfer ke tanggal: ' . $nextDay . ' dengan status draft');
            }
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $buffer,
            'is_complete' => $isComplete,
            'data_transferred' => $dataTransferred,
            
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal menyimpan data ke buffer.',
            'error' => $e->getMessage()
        ], 500);
    }
}
// METHOD BARU: Approve data buffer - SIMPLIFIED VERSION
public function approveBuffer($bufferId)
{
    try {
        DB::beginTransaction();

        $buffer = ElectricityMonitoringBuffer::findOrFail($bufferId);
        
        if ($buffer->status !== 'waiting_approval') {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak dalam status waiting approval.'
            ], 422);
        }

        $buffer->approve(auth()->id());

        // HAPUS: Transfer data tidak dilakukan di sini lagi
        // Karena sudah dilakukan di storeToBuffer ketika status menjadi waiting_approval

        // Cek apakah semua data untuk tanggal tersebut sudah diapprove
        $allApproved = ElectricityMonitoringBuffer::where('monitoring_date', $buffer->monitoring_date)
            ->whereIn('time_slot', ['06_today', '18', '22', '06_tomorrow'])
            ->where('status', 'approved')
            ->count() === 4;

        if ($allApproved) {
            // Pindahkan data dari buffer ke tabel utama
            $this->moveBufferToMain($buffer->monitoring_date);
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diapprove.' . ($allApproved ? ' Semua data sudah dipindahkan ke sistem utama.' : ''),
            'all_approved' => $allApproved
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal approve data.',
            'error' => $e->getMessage()
        ], 500);
    }
}

    // METHOD BARU: Reject data buffer
    public function rejectBuffer(Request $request, $bufferId)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        try {
            $buffer = ElectricityMonitoringBuffer::findOrFail($bufferId);
            
            if ($buffer->status !== 'waiting_approval') {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak dalam status waiting approval.'
                ], 422);
            }

            $buffer->reject(auth()->id(), $validated['rejection_reason']);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil direject.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal reject data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // METHOD BARU: Edit data yang sudah approved (masuk ke buffer)
    public function editToBuffer(Request $request, $electricityMonitoring)
    {
        $validated = $request->validate([
            'time_slot' => 'required|in:06_today,18,22,06_tomorrow',
            'lbp' => 'nullable|numeric|min:0',
            'bp' => 'nullable|numeric|min:0',
            'kwh' => 'nullable|numeric|min:0',
            'kvarh' => 'nullable|numeric|min:0',
            'voltage_a' => 'nullable|numeric|min:0',
            'voltage_b' => 'nullable|numeric|min:0',
            'voltage_c' => 'nullable|numeric|min:0',
            'current_a' => 'nullable|numeric|min:0',
            'current_b' => 'nullable|numeric|min:0',
            'current_c' => 'nullable|numeric|min:0',
            'beban' => 'nullable|numeric|min:0',
            'pf' => 'nullable|numeric|min:0|max:1',
            'dbp' => 'nullable|numeric|min:0',
            'tdbp' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $mainData = ElectricityMonitoring::findOrFail($electricityMonitoring);

            // Simpan ke buffer dengan operation_type = 'edit'
            $bufferData = [
                'monitoring_date' => $mainData->monitoring_date,
                'time_slot' => $validated['time_slot'],
                'lbp' => $validated['lbp'],
                'bp' => $validated['bp'],
                'kwh' => $validated['kwh'],
                'kvarh' => $validated['kvarh'],
                'voltage_a' => $validated['voltage_a'],
                'voltage_b' => $validated['voltage_b'],
                'voltage_c' => $validated['voltage_c'],
                'current_a' => $validated['current_a'],
                'current_b' => $validated['current_b'],
                'current_c' => $validated['current_c'],
                'beban' => $validated['beban'],
                'pf' => $validated['pf'],
                'dbp' => $validated['dbp'],
                'tdbp' => $validated['tdbp'],
                'keterangan' => $validated['keterangan'],
                'recorded_by' => auth()->id(),
                'status' => 'waiting_approval',
                'operation_type' => 'edit',
                'parent_id' => $electricityMonitoring
            ];

            $buffer = ElectricityMonitoringBuffer::create($bufferData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan edit berhasil disimpan dan menunggu approval.',
                'data' => $buffer
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan permintaan edit.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // METHOD BARU: Get buffer data by date and time slot
    public function getBufferData($date, $timeSlot)
    {
        try {
            $bufferData = ElectricityMonitoringBuffer::where('monitoring_date', $date)
                ->where('time_slot', $timeSlot)
                ->whereIn('status', ['draft', 'waiting_approval'])
                ->first();

            return response()->json([
                'success' => true,
                'data' => $bufferData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data buffer.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // METHOD BARU: Get buffer status for a date
    public function getBufferStatus($date)
    {
        try {
            $timeSlots = ['06_today', '18', '22', '06_tomorrow'];
            $status = [];

            foreach ($timeSlots as $slot) {
                $bufferData = ElectricityMonitoringBuffer::where('monitoring_date', $date)
                    ->where('time_slot', $slot)
                    ->whereIn('status', ['draft', 'waiting_approval'])
                    ->first();

                $status[$slot] = [
                    'exists' => !is_null($bufferData),
                    'status' => $bufferData ? $bufferData->status : 'empty',
                    'data' => $bufferData
                ];
            }

            $isComplete = ElectricityMonitoringBuffer::isDateComplete($date);

            return response()->json([
                'success' => true,
                'status' => $status,
                'is_complete' => $isComplete
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil status buffer.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /// App\Http\Controllers\ElectricityMonitoringController

private function moveBufferToMain($monitoringDate)
{
    $bufferData = ElectricityMonitoringBuffer::where('monitoring_date', $monitoringDate)
        ->where('status', 'approved')
        ->get()
        ->groupBy('time_slot');

    // Pastikan semua 4 time slot sudah diapprove
    if (count($bufferData) !== 4) {
        throw new \Exception('Not all time slots are approved yet.');
    }

    $mainData = [
        'monitoring_date' => $monitoringDate,
        'recorded_by' => auth()->id(),
    ];

    // Mapping data dari buffer ke struktur tabel utama - DIPERBAIKI
    $timeSlotMapping = [
        '06_today' => [
            'lbp' => 'lbp_06_today',
            'bp' => 'bp_06_today', 
            'kwh' => 'kwh_06_today',
            'kvarh' => 'kvarh_06_today',
            'voltage_a' => 'voltage_a_06',
            'voltage_b' => 'voltage_b_06',
            'voltage_c' => 'voltage_c_06',
            'current_a' => 'current_a_06',
            'current_b' => 'current_b_06',
            'current_c' => 'current_c_06',
            'beban' => 'beban_06',
            'pf' => 'pf_06',
            'dbp' => 'dbp_06',
            'tdbp' => 'tdbp_06',
            'keterangan' => 'keterangan_06'
        ],
        '18' => [
            'lbp' => 'lbp_18',
            'bp' => 'bp_18',
            'kwh' => 'kwh_18',
            'kvarh' => 'kvarh_18',
            'voltage_a' => 'voltage_a_18',
            'voltage_b' => 'voltage_b_18',
            'voltage_c' => 'voltage_c_18',
            'current_a' => 'current_a_18',
            'current_b' => 'current_b_18',
            'current_c' => 'current_c_18',
            'beban' => 'beban_18',
            'pf' => 'pf_18',
            'dbp' => 'dbp_18',
            'tdbp' => 'tdbp_18',
            'keterangan' => 'keterangan_18'
        ],
        '22' => [
            'lbp' => 'lbp_22',
            'bp' => 'bp_22',
            'kwh' => 'kwh_22',
            'kvarh' => 'kvarh_22',
            'voltage_a' => 'voltage_a_22',
            'voltage_b' => 'voltage_b_22',
            'voltage_c' => 'voltage_c_22',
            'current_a' => 'current_a_22',
            'current_b' => 'current_b_22',
            'current_c' => 'current_c_22',
            'beban' => 'beban_22',
            'pf' => 'pf_22',
            'dbp' => 'dbp_22',
            'tdbp' => 'tdbp_22',
            'keterangan' => 'keterangan_22'
        ],
        '06_tomorrow' => [
            'lbp' => 'lbp_06_tomorrow',
            'bp' => 'bp_06_tomorrow',
            'kwh' => 'kwh_06_tomorrow',
            'kvarh' => 'kvarh_06_tomorrow',
            'voltage_a' => 'voltage_a_06_tomorrow',
            'voltage_b' => 'voltage_b_06_tomorrow',
            'voltage_c' => 'voltage_c_06_tomorrow',
            'current_a' => 'current_a_06_tomorrow',
            'current_b' => 'current_b_06_tomorrow',
            'current_c' => 'current_c_06_tomorrow',
            'beban' => 'beban_06_tomorrow',
            'pf' => 'pf_06_tomorrow',
            'dbp' => 'dbp_06_tomorrow',
            'tdbp' => 'tdbp_06_tomorrow',
            'keterangan' => 'keterangan_06_tomorrow'
        ]
    ];

    foreach ($timeSlotMapping as $bufferSlot => $fieldMappings) {
        if (isset($bufferData[$bufferSlot])) {
            $data = $bufferData[$bufferSlot]->first();
            
            // Mapping setiap field dari buffer ke tabel utama
            foreach ($fieldMappings as $bufferField => $mainField) {
                $mainData[$mainField] = $data->{$bufferField} ?? 0;
            }
        }
    }

    // Hitung totals
    $mainData = $this->calculateTotals($mainData);

    // Cek apakah sudah ada data di tabel utama
    $existingMain = ElectricityMonitoring::where('monitoring_date', $monitoringDate)->first();

    if ($existingMain) {
        // Update existing data
        $existingMain->update($mainData);
    } else {
        // Create new data
        ElectricityMonitoring::create($mainData);
    }

    // Hapus data dari buffer setelah berhasil dipindahkan
    ElectricityMonitoringBuffer::where('monitoring_date', $monitoringDate)->delete();
}

    // METHOD PRIVATE: Get buffer summary
    private function getBufferSummary()
    {
        return [
            'total_draft' => ElectricityMonitoringBuffer::draft()->count(),
            'total_waiting_approval' => ElectricityMonitoringBuffer::waitingApproval()->count(),
            'total_approved' => ElectricityMonitoringBuffer::approved()->count(),
            'pending_dates' => ElectricityMonitoringBuffer::getBufferSummary()
        ];
    }
// Method untuk approve semua data dalam satu tanggal - SIMPLIFIED VERSION
public function approveDate(Request $request, $date)
{
    try {
        DB::beginTransaction();

        // Cek apakah semua time slot sudah terisi dan dalam status waiting_approval
        $timeSlots = ['06_today', '18', '22', '06_tomorrow'];
        $bufferData = ElectricityMonitoringBuffer::where('monitoring_date', $date)
            ->whereIn('time_slot', $timeSlots)
            ->where('status', 'waiting_approval')
            ->get();

        if ($bufferData->count() !== 4) {
            return response()->json([
                'success' => false,
                'message' => 'Data untuk tanggal ini belum lengkap atau tidak dalam status waiting approval.'
            ], 422);
        }

        // Approve semua data untuk tanggal tersebut
        ElectricityMonitoringBuffer::where('monitoring_date', $date)
            ->whereIn('time_slot', $timeSlots)
            ->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

        // HAPUS: Transfer data tidak dilakukan di sini lagi
        // Karena sudah dilakukan di storeToBuffer ketika status menjadi waiting_approval

        // Pindahkan data dari buffer ke tabel utama
        $this->moveBufferToMain($date);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Semua data untuk tanggal ' . $date . ' berhasil diapprove dan dipindahkan ke sistem utama.'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal approve data.',
            'error' => $e->getMessage()
        ], 500);
    }
}
// Method baru untuk reject semua data dalam satu tanggal
public function rejectDate(Request $request, $date)
{
    $validated = $request->validate([
        'rejection_reason' => 'required|string|max:500'
    ]);

    try {
        DB::beginTransaction();

        $timeSlots = ['06_today', '18', '22', '06_tomorrow'];
        
        // Reject semua data untuk tanggal tersebut
        ElectricityMonitoringBuffer::where('monitoring_date', $date)
            ->whereIn('time_slot', $timeSlots)
            ->where('status', 'waiting_approval')
            ->update([
                'status' => 'rejected',
                'approved_by' => auth()->id(),
                'rejection_reason' => $validated['rejection_reason']
            ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Semua data untuk tanggal ' . $date . ' berhasil direject.'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal reject data.',
            'error' => $e->getMessage()
        ], 500);
    }
}

// Method untuk mendapatkan summary per tanggal
public function getDateSummary($date)
{
    try {
        $timeSlots = ['06_today', '18', '22', '06_tomorrow'];
        
        $summary = [
            'date' => $date,
            'total_slots' => 4,
            'filled_slots' => 0,
            'draft_slots' => 0,
            'waiting_approval_slots' => 0,
            'approved_slots' => 0,
            'rejected_slots' => 0,
            'is_complete' => false,
            'can_approve' => false
        ];

        foreach ($timeSlots as $slot) {
            $bufferData = ElectricityMonitoringBuffer::where('monitoring_date', $date)
                ->where('time_slot', $slot)
                ->first();

            if ($bufferData) {
                $summary['filled_slots']++;
                $summary[$bufferData->status . '_slots']++;
            }
        }

        $summary['is_complete'] = ($summary['filled_slots'] === 4);
        $summary['can_approve'] = ($summary['waiting_approval_slots'] === 4);

        return response()->json([
            'success' => true,
            'summary' => $summary
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil summary tanggal.',
            'error' => $e->getMessage()
        ], 500);
    }
}

// Method untuk get buffer detail
public function getBufferDetail($bufferId)
{
    try {
        $buffer = ElectricityMonitoringBuffer::with(['recorder', 'approver'])->findOrFail($bufferId);

        return response()->json([
            'success' => true,
            'data' => $buffer
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Buffer data not found.'
        ], 404);
    }
}

// GANTI method editBuffer dan updateBuffer dengan ini:

/**
 * Edit buffer data - NEW METHOD NAME
 */
public function editBufferData($bufferId)
{
    try {
        \Log::info('=== EDIT BUFFER DATA CALLED ===');
        \Log::info('Buffer ID: ' . $bufferId);

        // Query sederhana langsung
        $buffer = ElectricityMonitoringBuffer::find($bufferId);

        if (!$buffer) {
            \Log::warning('Buffer not found: ' . $bufferId);
            return response()->json([
                'success' => false,
                'message' => 'Buffer data not found'
            ], 404);
        }

        \Log::info('Buffer found:', ['id' => $buffer->id, 'status' => $buffer->status]);

        // Return data sederhana
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $buffer->id,
                'monitoring_date' => $buffer->monitoring_date->format('Y-m-d'),
                'time_slot' => $buffer->time_slot,
                'lbp' => $buffer->lbp,
                'bp' => $buffer->bp,
                'kwh' => $buffer->kwh,
                'kvarh' => $buffer->kvarh,
                'voltage_a' => $buffer->voltage_a,
                'voltage_b' => $buffer->voltage_b,
                'voltage_c' => $buffer->voltage_c,
                'current_a' => $buffer->current_a,
                'current_b' => $buffer->current_b,
                'current_c' => $buffer->current_c,
                'beban' => $buffer->beban,
                'pf' => $buffer->pf,
                'dbp' => $buffer->dbp,
                'tdbp' => $buffer->tdbp,
                'keterangan' => $buffer->keterangan,
                'status' => $buffer->status,
                'operation_type' => $buffer->operation_type,
                'recorded_by' => $buffer->recorded_by
            ]
        ]);

    } catch (\Exception $e) {
        \Log::error('Edit buffer data error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

/**
 * Update buffer data - NEW METHOD NAME
 */
public function updateBufferData(Request $request, $bufferId)
{
    \Log::info('=== UPDATE BUFFER DATA CALLED ===');
    \Log::info('Buffer ID: ' . $bufferId);

    $validated = $request->validate([
        'lbp' => 'nullable|numeric|min:0',
        'bp' => 'nullable|numeric|min:0',
        'kwh' => 'nullable|numeric|min:0',
        'kvarh' => 'nullable|numeric|min:0',
        'voltage_a' => 'nullable|numeric|min:0',
        'voltage_b' => 'nullable|numeric|min:0',
        'voltage_c' => 'nullable|numeric|min:0',
        'current_a' => 'nullable|numeric|min:0',
        'current_b' => 'nullable|numeric|min:0',
        'current_c' => 'nullable|numeric|min:0',
        'beban' => 'nullable|numeric|min:0',
        'pf' => 'nullable|numeric|min:0|max:1',
        'dbp' => 'nullable|numeric|min:0',
        'tdbp' => 'nullable|numeric|min:0',
        'keterangan' => 'nullable|string|max:255',
    ]);

    try {
        DB::beginTransaction();

        $buffer = ElectricityMonitoringBuffer::find($bufferId);
        
        if (!$buffer) {
            return response()->json([
                'success' => false,
                'message' => 'Buffer data not found.'
            ], 404);
        }

        // Check if buffer is editable
        if (!in_array($buffer->status, ['draft', 'rejected'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only draft or rejected buffer data can be updated.'
            ], 422);
        }

        $buffer->update($validated);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Buffer data updated successfully.',
            'data' => $buffer
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Update buffer data error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update buffer data: ' . $e->getMessage()
        ], 500);
    }
}


// App\Http\Controllers\ElectricityMonitoringController

/**
 * Cek status transfer data untuk tanggal tertentu
 */
public function checkTransferStatus($date)
{
    try {
        $tomorrowData = ElectricityMonitoringBuffer::where('monitoring_date', $date)
            ->where('time_slot', '06_tomorrow')
            ->where('status', 'approved')
            ->first();

        $nextDay = \Carbon\Carbon::parse($date)->addDay()->format('Y-m-d');
        $transferredData = ElectricityMonitoringBuffer::where('monitoring_date', $nextDay)
            ->where('time_slot', '06_today')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'has_tomorrow_data' => !is_null($tomorrowData),
                'tomorrow_data_status' => $tomorrowData ? $tomorrowData->status : null,
                'next_day_has_data' => !is_null($transferredData),
                'next_day_data_status' => $transferredData ? $transferredData->status : null,
                'transfer_date' => $nextDay
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal memeriksa status transfer.'
        ], 500);
    }
}
    // ========== METHOD LAMA YANG TETAP DIJAGA ==========

    public function create()
    {
        return view('electricity-monitoring.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateElectricityData($request);

        try {
            DB::beginTransaction();

            $validated['recorded_by'] = auth()->id();
            $validated = $this->calculateTotals($validated);

            $monitoring = ElectricityMonitoring::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data monitoring listrik berhasil dibuat.',
                'data'    => $monitoring->load('recorder'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat data monitoring listrik. Silakan coba lagi.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show(ElectricityMonitoring $electricityMonitoring)
    {
        $electricityMonitoring->load('recorder');

        return response()->json([
            'monitoring'   => $electricityMonitoring,
            'calculations' => [
                'total_lbp'                     => $electricityMonitoring->total_lbp,
                'total_bp'                      => $electricityMonitoring->total_bp,
                'total_kwh'                     => $electricityMonitoring->total_kwh,
                'total_kvarh'                   => $electricityMonitoring->total_kvarh,
                'biaya_lbp'                     => $electricityMonitoring->biaya_lbp,
                'biaya_bp'                      => $electricityMonitoring->biaya_bp,
                'total_biaya'                   => $electricityMonitoring->total_biaya,
                'average_pf'                    => $electricityMonitoring->average_pf,
                'max_beban'                     => $electricityMonitoring->max_beban,
                'efficiency_ratio'              => $electricityMonitoring->efficiency_ratio,
                'consumption_06_to_18'          => $electricityMonitoring->consumption_06_to_18,
                'consumption_18_to_22'          => $electricityMonitoring->consumption_18_to_22,
                'consumption_22_to_06_next_day' => $electricityMonitoring->consumption_22_to_06_next_day,
                'all_keterangan'                => $electricityMonitoring->all_keterangan,
            ],
        ]);
    }

    public function edit(ElectricityMonitoring $electricityMonitoring)
    {
        return view('electricity-monitoring.edit', compact('electricityMonitoring'));
    }

    public function update(Request $request, ElectricityMonitoring $electricityMonitoring)
    {
        $validated = $this->validateElectricityData($request, $electricityMonitoring->id);

        try {
            DB::beginTransaction();

            $validated = $this->calculateTotals($validated);
            $electricityMonitoring->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data monitoring listrik berhasil diperbarui.',
                'data'    => $electricityMonitoring->load('recorder'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data monitoring listrik. Silakan coba lagi.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(ElectricityMonitoring $electricityMonitoring)
    {
        try {
            DB::beginTransaction();

            $electricityMonitoring->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data monitoring listrik berhasil dihapus.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data monitoring listrik. Silakan coba lagi.',
            ], 500);
        }
    }

    private function validateElectricityData(Request $request, $id = null)
    {
        $baseRules = [
            'keterangan'            => 'nullable|string|max:500',
            
            // Semua field menjadi nullable
            'lbp_06_today'          => 'nullable|numeric|min:0',
            'bp_06_today'           => 'nullable|numeric|min:0',
            'kwh_06_today'          => 'nullable|numeric|min:0',
            'kvarh_06_today'        => 'nullable|numeric|min:0',
            'voltage_a_06'          => 'nullable|numeric|min:0',
            'voltage_b_06'          => 'nullable|numeric|min:0',
            'voltage_c_06'          => 'nullable|numeric|min:0',
            'current_a_06'          => 'nullable|numeric|min:0',
            'current_b_06'          => 'nullable|numeric|min:0',
            'current_c_06'          => 'nullable|numeric|min:0',
            'beban_06'              => 'nullable|numeric|min:0',
            'pf_06'                 => 'nullable|numeric|min:0|max:1',
            'dbp_06'                => 'nullable|numeric|min:0',
            'tdbp_06'               => 'nullable|numeric|min:0',
            'keterangan_06'         => 'nullable|string|max:255',

            'lbp_18'                => 'nullable|numeric|min:0',
            'bp_18'                 => 'nullable|numeric|min:0',
            'kwh_18'                => 'nullable|numeric|min:0',
            'kvarh_18'              => 'nullable|numeric|min:0',
            'voltage_a_18'          => 'nullable|numeric|min:0',
            'voltage_b_18'          => 'nullable|numeric|min:0',
            'voltage_c_18'          => 'nullable|numeric|min:0',
            'current_a_18'          => 'nullable|numeric|min:0',
            'current_b_18'          => 'nullable|numeric|min:0',
            'current_c_18'          => 'nullable|numeric|min:0',
            'beban_18'              => 'nullable|numeric|min:0',
            'pf_18'                 => 'nullable|numeric|min:0|max:1',
            'dbp_18'                => 'nullable|numeric|min:0',
            'tdbp_18'               => 'nullable|numeric|min:0',
            'keterangan_18'         => 'nullable|string|max:255',

            'lbp_22'                => 'nullable|numeric|min:0',
            'bp_22'                 => 'nullable|numeric|min:0',
            'kwh_22'                => 'nullable|numeric|min:0',
            'kvarh_22'              => 'nullable|numeric|min:0',
            'voltage_a_22'          => 'nullable|numeric|min:0',
            'voltage_b_22'          => 'nullable|numeric|min:0',
            'voltage_c_22'          => 'nullable|numeric|min:0',
            'current_a_22'          => 'nullable|numeric|min:0',
            'current_b_22'          => 'nullable|numeric|min:0',
            'current_c_22'          => 'nullable|numeric|min:0',
            'beban_22'              => 'nullable|numeric|min:0',
            'pf_22'                 => 'nullable|numeric|min:0|max:1',
            'dbp_22'                => 'nullable|numeric|min:0',
            'tdbp_22'               => 'nullable|numeric|min:0',
            'keterangan_22'         => 'nullable|string|max:255',

            'lbp_06_tomorrow'       => 'nullable|numeric|min:0',
            'bp_06_tomorrow'        => 'nullable|numeric|min:0',
            'kwh_06_tomorrow'       => 'nullable|numeric|min:0',
            'kvarh_06_tomorrow'     => 'nullable|numeric|min:0',
            'voltage_a_06_tomorrow' => 'nullable|numeric|min:0',
            'voltage_b_06_tomorrow' => 'nullable|numeric|min:0',
            'voltage_c_06_tomorrow' => 'nullable|numeric|min:0',
            'current_a_06_tomorrow' => 'nullable|numeric|min:0',
            'current_b_06_tomorrow' => 'nullable|numeric|min:0',
            'current_c_06_tomorrow' => 'nullable|numeric|min:0',
            'beban_06_tomorrow'     => 'nullable|numeric|min:0',
            'pf_06_tomorrow'        => 'nullable|numeric|min:0|max:1',
            'dbp_06_tomorrow'       => 'nullable|numeric|min:0',
            'tdbp_06_tomorrow'      => 'nullable|numeric|min:0',
            'keterangan_06_tomorrow' => 'nullable|string|max:255',
        ];

        if (is_null($id)) {
            $baseRules['monitoring_date'] = [
                'required',
                'date',
                Rule::unique('electricity_monitorings'),
            ];
        } else {
            $baseRules['monitoring_date'] = [
                'required',
                'date',
                Rule::unique('electricity_monitorings')->ignore($id),
            ];
        }

        return $request->validate($baseRules);
    }

    // App\Http\Controllers\ElectricityMonitoringController

private function calculateTotals($data)
{
    // Berikan nilai default 0 untuk semua field yang kosong - DIPERBAIKI dengan nama kolom yang benar
    $lbpToday = $data['lbp_06_today'] ?? 0;
    $bpToday = $data['bp_06_today'] ?? 0;
    $kwhToday = $data['kwh_06_today'] ?? 0;
    $kvarhToday = $data['kvarh_06_today'] ?? 0;
    
    $lbpTomorrow = $data['lbp_06_tomorrow'] ?? 0;
    $bpTomorrow = $data['bp_06_tomorrow'] ?? 0;
    $kwhTomorrow = $data['kwh_06_tomorrow'] ?? 0;
    $kvarhTomorrow = $data['kvarh_06_tomorrow'] ?? 0;

    $data['total_lbp']   = $lbpTomorrow - $lbpToday;
    $data['total_bp']    = $bpTomorrow - $bpToday;
    $data['total_kwh']   = $kwhTomorrow - $kwhToday;
    $data['total_kvarh'] = $kvarhTomorrow - $kvarhToday;

    $data['biaya_lbp'] = $data['total_lbp'] * 1091 * 4000;
    $data['biaya_bp']  = $data['total_bp'] * 1609 * 4000;

    return $data;
}
    private function getMonitoringSummary()
    {
        $totalRecords    = ElectricityMonitoring::count();
        $todayRecord     = ElectricityMonitoring::whereDate('monitoring_date', today())->first();
        $yesterdayRecord = ElectricityMonitoring::whereDate('monitoring_date', today()->subDay())->first();
        $latestRecord    = ElectricityMonitoring::latest('monitoring_date')->first();
        $averageConsumption = ElectricityMonitoring::get()->avg('total_kwh');

        return [
            'total_records'             => $totalRecords,
            'today_record_exists'       => !is_null($todayRecord),
            'yesterday_record_exists'   => !is_null($yesterdayRecord),
            'latest_record_date'        => $latestRecord ? $latestRecord->monitoring_date->format('d/m/Y') : 'No data',
            'average_daily_consumption' => round($averageConsumption, 2),
        ];
    }

    public function getConsumptionStats(Request $request)
    {
        try {
            $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
            $endDate   = $request->get('end_date', now()->format('Y-m-d'));

            if ($startDate > $endDate) {
                return response()->json([
                    'success' => false,
                    'message' => 'Start date cannot be greater than end date.',
                ], 422);
            }

            $stats = ElectricityMonitoring::whereBetween('monitoring_date', [$startDate, $endDate])
                ->orderBy('monitoring_date', 'asc')
                ->get()
                ->map(function ($record) {
                    return [
                        'date'        => $record->monitoring_date->format('Y-m-d'),
                        'total_lbp'   => (float) $record->total_lbp,
                        'total_bp'    => (float) $record->total_bp,
                        'total_kwh'   => (float) $record->total_kwh,
                        'biaya_lbp'   => (float) $record->biaya_lbp,
                        'biaya_bp'    => (float) $record->biaya_bp,
                        'total_biaya' => (float) $record->total_biaya,
                    ];
                });

            $summary = [
                'total_days'  => $stats->count(),
                'total_lbp'   => $stats->sum('total_lbp'),
                'total_bp'    => $stats->sum('total_bp'),
                'total_kwh'   => $stats->sum('total_kwh'),
                'total_biaya' => $stats->sum('total_biaya'),
            ];

            return response()->json([
                'success' => true,
                'stats'   => $stats,
                'summary' => $summary,
                'period'  => [
                    'start_date' => $startDate,
                    'end_date'   => $endDate,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function checkDateAvailability($date)
    {
        $isAvailable = !ElectricityMonitoring::where('monitoring_date', $date)->exists();

        return response()->json([
            'success'        => true,
            'date_available' => $isAvailable,
            'message'        => $isAvailable ?
                'Tanggal tersedia untuk pencatatan.' :
                'Tanggal sudah memiliki data monitoring. Silakan pilih tanggal lain atau edit data yang sudah ada.',
        ]);
    }
}
