<?php

namespace App\Modules\Notifications\Controllers;

use App\Controllers\Admin\BaseAdminController;
use App\Modules\Notifications\Models\NotificationsModel;

class NotificationsController extends BaseAdminController
{
    protected NotificationsModel $notificationsModel;

    public function __construct()
    {
        parent::__construct();
        $this->notificationsModel = new NotificationsModel();
    }

    // -------------------------------------------------------
    // NOTIFICATIONS LIST
    // -------------------------------------------------------
    public function index(): mixed
    {
        $data = [
            'title'         => 'Notifications List',
            'datatables'    => true,
            'mainpage'      => 'notifications',
            'subpage'       => '',
            'notifications' => $this->notificationsModel->notificationList(),
        ];
        return $this->render('Modules/Notifications/index', $data);
    }

    // -------------------------------------------------------
    // SEND NOTIFICATION
    // -------------------------------------------------------
    public function sendNotification(): mixed
    {
        if ($this->request->getMethod() === 'post') {
            return $this->processSendNotification();
        }

        $data = [
            'title'     => 'Send Notification',
            'mainpage'  => 'notifications',
            'subpage'   => '',
            'select2'   => true,
            'customers' => $this->notificationsModel->getCustomers(),
            'vendors'   => $this->notificationsModel->getVendors(),
        ];
        return $this->render('Modules/Notifications/send_notification', $data);
    }

    private function processSendNotification(): mixed
    {
        $post = $this->request->getPost();
        $type = (int) ($post['type'] ?? 1);

        $rules = [
            'title'       => 'required|trim',
            'description' => 'required|trim',
            'type'        => 'required|in_list[1,2]',
        ];

        if ($type === 1) {
            $rules['customer_ids[]'] = 'required';
        } else {
            $rules['vendor_ids[]'] = 'required';
        }

        if (!$this->validate($rules)) {
            $this->session->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to(base_url('admin/notifications/send_notification'));
        }

        $lastPhone = $post['phone'] ?? '';

        // Save notification record (skip if phone filter active)
        $notifId = !$lastPhone
            ? $this->notificationsModel->addNotification($post)
            : 1;

        if (!$notifId) {
            $this->session->setFlashdata('error', 'Some error occurred!');
            return redirect()->to(base_url('admin/notifications/send_notification'));
        }

        $userIds = $type === 1
            ? ($post['customer_ids'] ?? [])
            : ($post['vendor_ids'] ?? []);

        $users = $this->notificationsModel->getUsers($type, $userIds);

        if (empty($users)) {
            $this->session->setFlashdata('error', 'No users found!');
            return redirect()->to(base_url('admin/notifications'));
        }

        // Stream output — send push notifications one by one
        @set_time_limit(0);
        @ini_set('memory_limit', '-1');

        if (ob_get_level() === 0) ob_start();

        echo '<pre style="font-family:monospace;padding:20px;">';
        echo '<strong>Sending Notifications...</strong>' . PHP_EOL . PHP_EOL;

        ob_flush();
        flush();

        // Load Firebase library (keep your existing library)
        $firebase = service('firebase'); // or instantiate directly

        foreach ($users as $key => $user) {
            if ($lastPhone && $lastPhone !== $user['phone']) continue;
            if ($lastPhone && $lastPhone === $user['phone']) $lastPhone = '';

            try {
                echo ($key + 1) . '. ' . date('Y-m-d H:i:s')
                    . ' : ' . $user['name']
                    . ' --- ' . $user['phone']
                    . ' --- ';

                ob_flush();
                flush();

                // Call your firebase push method
                // $response = $firebase->sendPush(
                //     $user['device_id'],
                //     $post['title'],
                //     $post['description'],
                //     $type
                // );

                $response = 'Sent'; // placeholder — replace with actual call

                if ($response !== 'Sent') {
                    $this->notificationsModel->updateInActive($type, (int) $user['id']);
                }

                echo $response . PHP_EOL;
                ob_flush();
                flush();

                sleep(2);

            } catch (\Exception $e) {
                echo 'Error for user ID ' . $user['id'] . ': ' . $e->getMessage() . PHP_EOL;
                ob_flush();
                flush();
                continue;
            }
        }

        echo PHP_EOL . '<strong>Done.</strong></pre>';
        ob_flush();
        flush();
        exit;
    }
}