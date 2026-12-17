<?php

namespace app\Controllers;

use app\Repositories\DashboardRepository;
use core\Controller;
use core\Request;

class AdminController extends Controller
{
    private DashboardRepository $dashboard;

    public function __construct(Request $request)
    {
        parent::__construct($request);
        $this->dashboard = new DashboardRepository();
    }

    public function dashboard(): void
    {
        $this->view('admin.dashboard', [
            'title' => 'Дашборд',
            'stats' => $this->dashboard->getStats(),
            'recentOrders' => $this->dashboard->getRecentOrders(5),
            'recentReviews' => $this->dashboard->getRecentReviews(4),
        ], 'admin');
    }
}