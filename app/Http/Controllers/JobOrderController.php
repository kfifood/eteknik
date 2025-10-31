<?php

namespace App\Http\Controllers;

use App\Models\JobOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class JobOrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $priority = $request->get('priority');
        $perPage = $request->get('per_page', 10); // Tambahkan pagination

        $jobOrders = JobOrder::with(['supervisor'])
            ->withCount(['materialRequests', 'toolLoans'])
            ->when($search, function($query) use ($search) {
                return $query->search($search);
            })
            ->when($status, function($query) use ($status) {
                return $query->status($status);
            })
            ->when($priority, function($query) use ($priority) {
                return $query->priority($priority);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString(); // Pertahankan filter

        return view('job-orders.index', compact('jobOrders', 'search', 'status', 'priority', 'perPage'));
    }

    public function store(Request $request)
    {
        \Log::info('Job Order Store Request:', $request->all());
        
        $validated = $request->validate([
            'job_number' => 'nullable|string|max:255|unique:job_orders,job_number', // Ubah jadi nullable
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'technician_id' => 'required|array|min:1',
            'technician_id.*' => 'exists:users,id',
            'supervisor_id' => 'nullable|exists:users,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'priority' => 'required|integer|in:1,2,3,4'
        ]);

        try {
            DB::beginTransaction();

            // Convert array technician_id to comma-separated string
            $validated['technician_id'] = implode(',', $validated['technician_id']);
            
            // Generate job number jika kosong
            if (empty($validated['job_number'])) {
                $validated['job_number'] = JobOrder::generateJobNumber();
            }
            
            $validated['status'] = 'pending';

            $jobOrder = JobOrder::create($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Job Order created successfully.',
                'generated_job_number' => empty($request->job_number) ? $jobOrder->job_number : null
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating job order: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create job order. Please try again.'
            ], 500);
        }
    }


    public function show(JobOrder $jobOrder)
{
    try {
        // Load technicians data
        $technicianIds = $jobOrder->getTechnicianIdsAttribute();
        $technicians = User::whereIn('id', $technicianIds)->get(['id', 'full_name', 'username']);
        
        $jobOrder->load([
            'supervisor' => function($query) {
                $query->select('id', 'full_name', 'username');
            },
            'materialRequests' => function($query) {
                $query->select('id', 'job_order_id', 'request_number', 'status', 'created_at')
                      ->latest();
            },
            'toolLoans' => function($query) {
                $query->select('id', 'job_order_id', 'loan_number', 'status', 'loan_date', 'created_at')
                      ->latest();
            }
        ]);

        // Add technicians to jobOrder object for response
        $jobOrder->technicians = $technicians;

        \Log::info('JobOrder loaded:', [
            'id' => $jobOrder->id,
            'technicians_count' => $technicians->count(),
            'supervisor' => $jobOrder->supervisor ? $jobOrder->supervisor->full_name : 'null',
            'material_requests_count' => $jobOrder->materialRequests->count(),
            'tool_loans_count' => $jobOrder->toolLoans->count()
        ]);

        return response()->json([
            'jobOrder' => $jobOrder,
            'material_requests_count' => $jobOrder->materialRequests->count(),
            'tool_loans_count' => $jobOrder->toolLoans->count(),
            'is_overdue' => $jobOrder->is_overdue
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in JobOrderController::show: ' . $e->getMessage());
        
        return response()->json([
            'error' => 'Failed to load job order details',
            'message' => $e->getMessage()
        ], 500);
    }
}

   public function update(Request $request, JobOrder $jobOrder)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'location' => 'required|string|max:255',
        'technician_id' => 'required|array|min:1', // Ubah menjadi array
        'technician_id.*' => 'exists:users,id', // Validasi setiap element array
        'supervisor_id' => 'nullable|exists:users,id',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'priority' => 'required|integer|in:1,2,3,4',
        'status' => 'required|string|in:pending,in_progress,completed,cancelled'
    ]);

    try {
        DB::beginTransaction();

        // Convert array technician_id to comma-separated string
        $validated['technician_id'] = implode(',', $validated['technician_id']);

        $jobOrder->update($validated);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Job Order updated successfully.'
        ]);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error updating job order: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update job order. Please try again.'
        ], 500);
    }
}

    public function destroy(JobOrder $jobOrder)
    {
        try {
            DB::beginTransaction();

            // Check if job order has related records
            if ($jobOrder->materialRequests()->exists() || $jobOrder->toolLoans()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete job order because it has associated material requests or tool loans.'
                ], 422);
            }

            $jobOrder->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Job Order deleted successfully.'
            ]);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete job order. Please try again.'
            ], 500);
        }
    }

    public function updateStatus(Request $request, JobOrder $jobOrder)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:pending,in_progress,completed,cancelled'
        ]);

        try {
            $jobOrder->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Job Order status updated successfully.'
            ]);
                
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update job order status. Please try again.'
            ], 500);
        }
    }

    // Get technicians and supervisors for dropdowns
public function getFormData()
{
    try {
        \Log::info('JobOrderController::getFormData called');
        
        $technicians = User::where('role', 'technician')
            ->where('is_active', true)
            ->get(['id', 'full_name', 'username']);

        $supervisors = User::where('role', 'supervisor')
            ->where('is_active', true)
            ->get(['id', 'full_name', 'username']);

        \Log::info('Technicians found: ' . $technicians->count());
        \Log::info('Supervisors found: ' . $supervisors->count());

        return response()->json([
            'success' => true,
            'technicians' => $technicians,
            'supervisors' => $supervisors
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in JobOrderController::getFormData: ' . $e->getMessage());
        \Log::error($e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to load form data: ' . $e->getMessage()
        ], 500);
    }
}
public function generateJobNumber(Request $request)
{
    try {
        $suggestedJobNumber = JobOrder::generateJobNumber();

        return response()->json([
            'success' => true,
            'suggested_job_number' => $suggestedJobNumber
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate job number'
        ], 500);
    }
}
}