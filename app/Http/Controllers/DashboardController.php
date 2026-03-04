<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard overview.
     */
    public function index(): View
    {
        $user = auth()->user();
        $businessId = $user->getBusinessId();

        $totalCustomers = Customer::where('business_id', $businessId)->count();
        $totalServices = Service::where('business_id', $businessId)->count();
        $totalBookings = Booking::where('business_id', $businessId)->count();
        $totalRevenue = Payment::where('business_id', $businessId)->where('status', 'completed')->sum('amount');

        // This month (for quick context)
        $bookingsThisMonth = Booking::where('business_id', $businessId)
            ->whereBetween('scheduled_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();
        $revenueThisMonth = Payment::where('business_id', $businessId)
            ->where('status', 'completed')
            ->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount');

        // Last 12 months: bookings per month
        $bookingsPerMonth = Booking::where('business_id', $businessId)
            ->selectRaw('DATE_FORMAT(scheduled_at, "%Y-%m") as month, COUNT(*) as count')
            ->where('scheduled_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Last 12 months: revenue per month
        $revenuePerMonth = Payment::where('business_id', $businessId)
            ->where('status', 'completed')
            ->selectRaw('DATE_FORMAT(paid_at, "%Y-%m") as month, COALESCE(SUM(amount), 0) as total')
            ->where('paid_at', '>=', now()->subMonths(11)->startOfMonth())
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Fill in missing months with 0
        $labels = [];
        for ($i = 11; $i >= 0; $i--) {
            $labels[] = now()->subMonths($i)->format('Y-m');
        }
        $bookingsChart = [];
        $revenueChart = [];
        foreach ($labels as $month) {
            $bookingsChart[] = $bookingsPerMonth[$month] ?? 0;
            $revenueChart[] = (float) ($revenuePerMonth[$month] ?? 0);
        }
        $chartLabels = array_map(function ($m) {
            return now()->parse($m . '-01')->format('M Y');
        }, $labels);

        return view('dashboard.index', [
            'totalCustomers' => $totalCustomers,
            'totalServices' => $totalServices,
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue,
            'bookingsThisMonth' => $bookingsThisMonth,
            'revenueThisMonth' => $revenueThisMonth,
            'chartLabels' => $chartLabels,
            'bookingsChartData' => $bookingsChart,
            'revenueChartData' => $revenueChart,
        ]);
    }
}
