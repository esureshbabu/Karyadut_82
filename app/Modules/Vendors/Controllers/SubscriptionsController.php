<?php

namespace App\Modules\Vendors\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Vendors\Models\SubscriptionsModel;

class SubscriptionsController extends BaseAdminController
{
    protected SubscriptionsModel $subscriptionsModel;

    public function __construct()
    {
        parent::__construct();
        $this->subscriptionsModel = new SubscriptionsModel();
    }

    public function index(): mixed
    {
        return $this->active();
    }

    public function active(): mixed
    {
        $data = [
            'title'         => 'Active Subscriptions',
            'tab'           => 'active',
            'datatables'    => true,
            'mainpage'      => 'subscriptions',
            'subpage'       => 'active',
            'subscriptions' => $this->subscriptionsModel->getActiveSubscriptions(),
            'counts'        => $this->subscriptionsModel->getCounts(),
        ];
        return $this->render('Modules/Vendors/Subscriptions/index', $data);
    }

    public function inactive(): mixed
    {
        $data = [
            'title'         => 'Expired Subscriptions',
            'tab'           => 'expired',
            'datatables'    => true,
            'mainpage'      => 'subscriptions',
            'subpage'       => 'expired',
            'subscriptions' => $this->subscriptionsModel->getExpiredSubscriptions(),
            'counts'        => $this->subscriptionsModel->getCounts(),
        ];
        return $this->render('Modules/Vendors/Subscriptions/index', $data);
    }

    public function vendorHistory(): mixed
    {
        $vendorId = (int) $this->request->getPost('vendor_id');

        if (!$vendorId) {
            return $this->response->setJSON(['status' => false, 'message' => 'Invalid request']);
        }

        $rows = $this->subscriptionsModel->getVendorSubscriptions($vendorId);
        $now  = time();

        $html = '';
        if (!empty($rows)) {
            foreach ($rows as $i => $r) {
                $start   = date('d M Y', strtotime($r['start_date']));
                $end     = date('d M Y', strtotime($r['end_date']));
                $expired = strtotime($r['end_date']) < $now;
                $badge   = $expired
                    ? '<span class="label label-danger">Expired</span>'
                    : '<span class="label label-success">Active</span>';

                $html .= '<tr>
                    <td>' . ($i + 1) . '</td>
                    <td>' . $start . '</td>
                    <td>' . $end . '</td>
                    <td>' . $badge . '</td>
                    <td><code>#' . esc($r['payment_id']) . '</code></td>
                    <td>' . date('d M Y, h:i A', strtotime($r['created_at'])) . '</td>
                </tr>';
            }
        } else {
            $html = '<tr><td colspan="6" class="text-center text-muted">No subscription history found.</td></tr>';
        }

        return $this->response->setJSON([
            'status'        => true,
            'html'          => $html,
            'vendor_name'   => $rows[0]['vendor_name']   ?? '',
            'business_name' => $rows[0]['business_name'] ?? '',
        ]);
    }
}