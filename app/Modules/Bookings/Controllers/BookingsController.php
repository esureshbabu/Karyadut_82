<?php

namespace App\Modules\Bookings\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Bookings\Models\BookingsModel;

class BookingsController extends BaseAdminController
{
    protected $bookingsModel;

    public function __construct()
    {
        parent::__construct();
        $this->bookingsModel = new BookingsModel();
    }

    public function index(): mixed
    {
        return $this->showBookings();
    }

    public function showBookings(): mixed
    {
        $data = [
            'title'    => 'Completed Bookings List',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->myBookings([4]),
        ];
        return $this->render('Modules/Bookings/index', $data);
    }

    public function ongoing(): mixed
    {
        $data = [
            'title'    => 'Ongoing Bookings List',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->myBookings([1]),
        ];
        return $this->render('Modules/Bookings/ongoing', $data);
    }

    public function newRequests(): mixed
    {
        $data = [
            'title'    => 'New Request List',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->myBookings([0]),
        ];
        return $this->render('Modules/Bookings/new', $data);
    }

    public function customerCancel(): mixed
    {
        $data = [
            'title'    => 'Customer Cancel List',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->myBookings([2]),
        ];
        return $this->render('Modules/Bookings/customercancel', $data);
    }

    public function vendorCancel(): mixed
    {
        $data = [
            'title'    => 'Vendor Cancel List',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->myBookings([3]),
        ];
        return $this->render('Modules/Bookings/vendorcancel', $data);
    }

    public function view(string $id): mixed
    {
        $parts      = explode('_', $id);
        $status     = (int) $parts[0];
        $bookingId  = (int) $parts[1];

        $bookings = $this->bookingsModel->myBookings([$status], $bookingId);

        $data = [
            'title'        => 'View Booking',
            'bookings'     => $bookings[0] ?? [],
            'mainpage' => 'bookings',
            'vendors'      => $this->bookingsModel->vendorComments($bookingId),
            'transactions' => $this->bookingsModel->myBookingsTransactions($bookingId),
        ];
        return $this->render('Modules/Bookings/view', $data);
    }

    public function vendorBooking(): mixed
    {
        $data = [
            'title'    => 'Vendor Booking',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->vendorBooking(),
        ];
        return $this->render('Modules/Bookings/vendorbooking', $data);
    }

    public function customerBooking(): mixed
    {
        $data = [
            'title'    => 'Customer Booking',
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->customerBooking(),
        ];
        return $this->render('Modules/Bookings/customerbooking', $data);
    }

    public function viewAll(string $id): mixed
    {
        $parts  = explode('_', $id);
        $custId = (int) $parts[0];
        $type   = isset($parts[1]) ? (int) $parts[1] : 1;
        $status = $type == 1 ? 2 : 3;

        $data = [
            'title'    => $type == 1 ? 'Customer Completed Booking' : 'Vendor Completed Booking',
            'id'       => $custId,
            'type'     => $type,
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->specificCustomerBooking(4, $custId, $type),
        ];
        return $this->render('Modules/Bookings/completedsub', $data);
    }

    public function viewCancelBooking(string $id): mixed
    {
        $parts  = explode('_', $id);
        $custId = (int) $parts[0];
        $type   = isset($parts[1]) ? (int) $parts[1] : 1;
        $status = $type == 1 ? 2 : 3;

        $data = [
            'title'    => $type == 1 ? 'Customer Canceled Booking' : 'Vendor Canceled Booking',
            'id'       => $custId,
            'type'     => $type,
            'mainpage' => 'bookings',
            'datatables' => true,
            'bookings' => $this->bookingsModel->specificCustomerBooking($status, $custId, $type),
        ];
        return $this->render('Modules/Bookings/canceledsub', $data);
    }

    public function changeBookingStatus(): mixed
    {
        $id   = (int) $this->request->getPost('id');
        $resp = $this->bookingsModel->changeBookingStatus($id);
        return $this->response->setJSON(['status' => $resp]);
    }
}