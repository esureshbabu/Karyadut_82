<?php

namespace App\Modules\Laundry\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Laundry\Models\LaundryModel;

class LaundryController extends BaseAdminController
{
    protected LaundryModel $laundryModel;

    // Status codes match enum('0','1','2','3','4','5','6','7')
    // 0=new, 1=confirmed, 2=pickup_assigned, 3=pickup_completed,
    // 4=delivery_assigned, 5=completed, 6=admin_cancelled, 7=customer_cancelled
    private array $statusMap = [
        'new_requests'       => [0],
        'order_confirmed'    => [1],
        'pickup_assigned'    => [2],
        'pickup_completed'   => [3],
        'delivery_assigned'  => [4],
        'completed'          => [5],
        'admin_cancelled'    => [6],
        'customer_cancelled' => [7],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->laundryModel = new LaundryModel();
    }

    // -------------------------------------------------------
    // CHARGES
    // -------------------------------------------------------
    public function charges(): mixed
    {
        $data = [
            'title'        => 'Laundry Charges',
            'datatables'   => true,
            'changeStatus' => true,
            'charges'      => $this->laundryModel->getCharges(),
        ];
        return $this->render('Modules/Laundry/charges', $data);
    }

    public function addCharges(): mixed
    {
        $data = [
            'title'    => 'Add Charges',
            'mainpage'  => 'laundry/charges',
            'mainpage_title'  => 'Laundry Charges',
            'charge'   => null,
        ];
        return $this->render('Modules/Laundry/form_charges', $data);
    }

    public function editCharges(int $id): mixed
    {
        $charge = $this->laundryModel->getCharge($id);
        if (!$charge) {
            session()->setFlashdata('error', 'Invalid charge ID');
            return redirect()->to(base_url('admin/laundry/charges'));
        }

        $data = [
            'title'    => 'Edit Charges',
            'mainpage' => 'laundry/charges',
            'mainpage_title'  => 'Laundry Charges',
            'charge'   => $charge,
        ];
        return $this->render('Modules/Laundry/form_charges', $data);
    }

    public function submitCharges(): mixed
    {
        $post = $this->request->getPost();
        $id   = (int) ($post['id'] ?? 0);

        $rules = [
            'name'         => 'required|min_length[3]',
            'kg_pcs'       => 'required',
            'market_price' => 'required',
            'our_price'    => 'required',
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to($id
                ? base_url('admin/laundry/edit_charges/' . $id)
                : base_url('admin/laundry/add_charges'));
        }

        unset($post['id']);
        $rs = $this->laundryModel->saveCharge($post, $id);

        session()->setFlashdata(
            $rs ? 'success' : 'error',
            $rs
                ? ($id ? 'Charges updated successfully!' : 'Charges added successfully!')
                : 'Failed to save charges, please try again!'
        );

        return redirect()->to(base_url('admin/laundry/charges'));
    }

    // -------------------------------------------------------
    // BOOKINGS — all status variants share one view
    // -------------------------------------------------------
    public function index(): mixed
    {
        return $this->newRequests();
    }

    public function newRequests(): mixed
    {
        return $this->loadBookings('new_requests', 'New Requests');
    }

    public function orderConfirmed(): mixed
    {
        return $this->loadBookings('order_confirmed', 'Order Confirmed');
    }

    public function pickupAssigned(): mixed
    {
        return $this->loadBookings('pickup_assigned', 'Pickup Assigned');
    }

    public function pickupCompleted(): mixed
    {
        return $this->loadBookings('pickup_completed', 'Pickup Completed');
    }

    public function deliveryAssigned(): mixed
    {
        return $this->loadBookings('delivery_assigned', 'Delivery Assigned');
    }

    public function completed(): mixed
    {
        return $this->loadBookings('completed', 'Completed Bookings');
    }

    public function adminCancelled(): mixed
    {
        return $this->loadBookings('admin_cancelled', 'Admin Cancelled');
    }

    public function customerCancelled(): mixed
    {
        return $this->loadBookings('customer_cancelled', 'Customer Cancelled');
    }

    private function loadBookings(string $statusKey, string $title): mixed
    {
        $statuses = $this->statusMap[$statusKey] ?? [0];

        $data = [
            'title'      => $title,
            'tab'        => $statusKey,
            'mainpage'   => 'laundry',
            'datatables' => true,
            'bookings'   => $this->laundryModel->getBookingsByStatus($statuses),
        ];
        return $this->render('Modules/Laundry/bookings', $data);
    }

    public function view(int $id): mixed
    {
        $booking = $this->laundryModel->getBooking($id);
        if (!$booking) {
            session()->setFlashdata('error', 'Booking not found');
            return redirect()->to(base_url('admin/laundry'));
        }

        $data = [
            'title'    => 'View Booking',
            'mainpage' => 'laundry',
            'booking'  => $booking,
        ];
        return $this->render('Modules/Laundry/view', $data);
    }

    // -------------------------------------------------------
    // STATUS UPDATE  ← NEW
    // -------------------------------------------------------

    /**
     * AJAX POST: admin/laundry/change_order_status
     *
     * Body params:
     *   id            int   booking_id
     *   status        int   new status code
     *   pickup_boy_id int   required when status = 2 or 4
     */
    public function changeOrderStatus(): mixed
    {
        $response = ['status' => false, 'msg' => ''];

        $rules = [
            'id'     => 'required|is_natural_no_zero',
            'status' => 'required|is_natural',
        ];

        $post   = $this->request->getPost();
        $status = (int) ($post['status'] ?? 0);

        // Pickup or delivery assignment requires a boy ID
        if (in_array($status, [2, 4])) {
            $rules['pickup_boy_id'] = 'required|is_natural_no_zero';
        }

        if (!$this->validate($rules)) {
            $response['msg'] = implode(' ', $this->validator->getErrors());
            return $this->response->setJSON($response);
        }

        $bookingId = (int) $post['id'];
        $boyId     = (int) ($post['pickup_boy_id'] ?? 0);

        $rec = $this->laundryModel->getOrder($bookingId);
        if (!$rec) {
            $response['msg'] = 'No data found.';
            return $this->response->setJSON($response);
        }
        $updated = $this->laundryModel->changeOrderStatus($bookingId, $status, $boyId);
        if (!$updated) {
            $response['msg'] = 'Failed to update. Please try again.';
            return $this->response->setJSON($response);
        }

        $response['status'] = true;

        // Push notification to customer
        $deviceId = $this->laundryModel->getCustomerDeviceId((int) $rec->customer_id);
        if ($deviceId) {
            $firebase = service('firebase');
            $firebase->send_push(
                null,
                [$deviceId],
                "Here's an update on the status of your laundry service:\r\nCurrent Status: "
                    . order_status_for_customer($status),
                'Laundry Service Status Update',
                1
            );
        }

        return $this->response->setJSON($response);
    }

    /**
     * AJAX GET: admin/laundry/get_pickup_boys/{status}
     *
     * Returns pickup boys formatted for bootbox select prompt.
     * status=2 → pickup, status=4 → delivery
     */
    public function getPickupBoys(int $status = 2): mixed
    {
        $response = ['status' => false];

        $recs = $this->laundryModel->getPickupBoys();
        if (empty($recs)) {
            return $this->response->setJSON($response);
        }

        $label  = ($status === 2) ? 'Select Pickup Boy' : 'Select Delivery Boy';
        $data   = [['text' => $label, 'value' => '']];

        foreach ($recs as $row) {
            $data[] = ['text' => $row['name'], 'value' => $row['id']];
        }

        $response['status'] = true;
        $response['data']   = $data;

        return $this->response->setJSON($response);
    }

    // -------------------------------------------------------
    // CUSTOMERS
    // -------------------------------------------------------
    public function customers(): mixed
    {
        $data = [
            'title'        => 'Laundry Customers',
            'mainpage'     => 'laundry',
            'subpage'      => 'customers',
            'datatables'   => true,
            'changeStatus' => true,
            'customer'     => $this->laundryModel->getCustomers(),
        ];
        return $this->render('Modules/Laundry/customers', $data);
    }

    public function viewCustomer(int $id): mixed
    {
        $customer = $this->laundryModel->getCustomer($id);
        if (!$customer) {
            session()->setFlashdata('error', 'Customer not found');
            return redirect()->to(base_url('admin/laundry/customers'));
        }

        $data = [
            'title'    => 'View Customer',
            'mainpage' => 'laundry',
            'customer' => $customer,
        ];
        return $this->render('Modules/Laundry/view_customer', $data);
    }
}
