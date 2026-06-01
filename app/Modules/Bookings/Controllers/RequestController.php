<?php

namespace App\Modules\Bookings\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Bookings\Models\RequestModel;

class RequestController extends BaseAdminController
{
    protected RequestModel $requestModel;

    public function __construct()
    {
        parent::__construct();
        $this->requestModel = new RequestModel();
    }

    public function index(): mixed
    {
        return $this->showBookings();
    }

    // New Work Request — status 0, no vendor comments, future date
    public function showBookings(): mixed
    {
        $all = $this->requestModel->getBookings([0]);

        $filtered = array_filter($all, function ($b) {
            $hasComments = !empty($this->requestModel->getVendorComments((int) $b['booking_id']));
            return !$hasComments && $b['date'] >= date('Y-m-d');
        });

        $data = [
            'title'      => 'New Work Request',
            'tab'        => 'new',
            'mainpage'   => 'request',
            'subpage'    => 'request',
            'datatables' => true,
            'bookings'   => array_values($filtered),
        ];
        return $this->render('Modules/Bookings/Request/bookings', $data);
    }

    // Proposed Request — expired_bookings with ongoing=true
    public function ongoing(): mixed
    {
        $data = [
            'title'      => 'Proposed Request',
            'tab'        => 'ongoing',
            'mainpage'   => 'request',
            'subpage'    => 'request',
            'datatables' => true,
            'bookings'   => $this->requestModel->getExpiredBookings(true),
        ];
        return $this->render('Modules/Bookings/Request/ongoing', $data);
    }

    // Open Work Request — status 0, no vendor comments, past date
    public function openRequest(): mixed
    {
        $all    = $this->requestModel->getBookings([0]);
        $future = date('Y-m-d', strtotime('+1 day'));

        $filtered = array_filter($all, function ($b) use ($future) {
            $hasComments = !empty($this->requestModel->getVendorComments((int) $b['booking_id']));
            return !$hasComments && $b['date'] < $future;
        });

        $data = [
            'title'      => 'Open Work Request',
            'tab'        => 'open',
            'mainpage'   => 'request',
            'subpage'    => 'request',
            'datatables' => true,
            'bookings'   => array_values($filtered),
        ];
        return $this->render('Modules/Bookings/Request/bookings', $data);
    }

    // Expired Request — expired_bookings with ongoing=false
    public function expiredRequest(): mixed
    {
        $data = [
            'title'      => 'Expired Request List',
            'tab'        => 'expired',
            'mainpage'   => 'request',
            'subpage'    => 'request',
            'datatables' => true,
            'bookings'   => $this->requestModel->getExpiredBookings(false),
        ];
        return $this->render('Modules/Bookings/Request/ongoing', $data);
    }

    // View single booking
    public function view(int $status, int $bookingId): mixed
    {
        $bookings = $this->requestModel->getBookings([$status], $bookingId);
        $booking  = $bookings[0] ?? null;

        if (!$booking) {
            $this->session->setFlashdata('error', 'Booking not found');
            return redirect()->to(base_url('admin/request'));
        }

        $data = [
            'title'    => 'View Request',
            'tab'      => 'view',
            'mainpage' => 'request',
            'subpage'  => 'request',
            'bookings' => $booking,
            'vendors'  => $this->requestModel->getVendorComments($bookingId),
        ];
        return $this->render('Modules/Bookings/Request/view', $data);
    }
}