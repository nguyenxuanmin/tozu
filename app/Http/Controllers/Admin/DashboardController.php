<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index(){
        $countProduct = Product::count();
        $countOrder = Order::count();
        $countContact = Contact::where('isRead',0)->count();
        $totalRevenue = Order::sumTotalForYear();
        $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, SUM(total) as revenue')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('revenue', 'month');
        $dataMonthlyRevenue = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataMonthlyRevenue[] = $monthlyRevenue[$i] ?? 0;
        }

        return view('admin.dashboard',[
            'countProduct' => $countProduct,
            'countOrder' => $countOrder,
            'countContact' => $countContact,
            'totalRevenue' => $totalRevenue,
            'dataMonthlyRevenue' => $dataMonthlyRevenue
        ]);
    }
}
