<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\JobOrder;
use App\Models\MaterialRequest;
use App\Models\ToolLoan;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama - perbaikan query untuk menghindari error
        $stats = [
            'total_items' => Item::count(),
            'active_items' => Item::where('is_active', true)->count(),
            'total_categories' => Category::where('is_active', true)->count(),
            'total_units' => Unit::where('is_active', true)->count(),
            'active_job_orders' => JobOrder::whereIn('status', ['pending', 'in_progress'])->count(),
            'pending_job_orders' => JobOrder::where('status', 'pending')->count(),
            'total_material_requests' => MaterialRequest::count(),
            'pending_material_requests' => MaterialRequest::where('status', 'pending')->count(),
            'active_tool_loans' => ToolLoan::whereIn('status', ['approved', 'on_loan'])->count(),
            'pending_tool_loans' => ToolLoan::where('status', 'pending')->count(),
        ];

        // Data terbaru dengan error handling
        try {
            $recentJobOrders = JobOrder::with(['technician', 'supervisor'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentJobOrders = collect();
        }

        try {
            $recentMaterialRequests = MaterialRequest::with(['jobOrder', 'technician', 'approvedBy'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentMaterialRequests = collect();
        }

        try {
            $recentToolLoans = ToolLoan::with(['technician', 'jobOrder', 'approvedBy'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } catch (\Exception $e) {
            $recentToolLoans = collect();
        }

        return view('dashboard', compact(
            'stats', 
            'recentJobOrders', 
            'recentMaterialRequests', 
            'recentToolLoans'
        ));
    }
}