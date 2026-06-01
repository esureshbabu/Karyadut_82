<?php

if (!function_exists('left_navigation')) {
    function left_navigation(array $options = []): array
    {
        $db = \Config\Database::connect();

        $builder = $db->table('modules as m')
            ->select("m.module_id, m.module_name, m.alias_name, m.module_link, m.module_icon,
                      GROUP_CONCAT(p.page_name ORDER BY p.order_no ASC) as page_name,
                      GROUP_CONCAT(p.page_link ORDER BY p.order_no ASC) as page_link,
                      GROUP_CONCAT(p.status ORDER BY p.order_no ASC) as page_status")
            ->join('pages as p', 'p.module_id = m.module_id', 'left')
            ->groupBy('m.module_id')
            ->orderBy('m.order_no', 'ASC')
            ->orderBy('p.order_no', 'ASC');

        // Filter by status
        if (isset($options['status'])) {
            $builder->where('m.status', '1')
                    ->where('p.status', '1');
        }

        // Filter by module permissions
        $module_permissions = session()->get('module_permission');
        if (!empty($module_permissions)) {
            $builder->whereIn('m.module_id', $module_permissions);
        }

        // Filter by page permissions
        $page_permissions = session()->get('page_permission');
        if (!empty($page_permissions)) {
            $builder->groupStart()
                        ->where('p.page_id IS NULL', null, false)
                        ->orWhereIn('p.page_id', $page_permissions)
                    ->groupEnd();
        }

        $results = $builder->get()->getResultArray();
        // debug($builder);exit;
        // Add admin/ prefix to all links
        foreach ($results as &$module) {
            $module['module_link'] = 'admin/' . ltrim($module['module_link'], '/');

            if (!empty($module['page_link'])) {
                $pageLinks = explode(',', $module['page_link']);
                $pageLinks = array_map(fn($link) => 'admin/' . ltrim(trim($link), '/'), $pageLinks);
                $module['page_link'] = implode(',', $pageLinks);
            }
        }

        return $results;
    }
}

if (!function_exists('debug')) {
    function debug($ele = array()) {

        echo '<pre>';

        print_r($ele);

        $data=debug_backtrace();
        echo '<br>File Name => '.$data[0]['file'];
        echo '<br>Line No => '.$data[0]['line'];

    }
}


if (!function_exists('order_status_for_admin')) {
    function order_status_for_admin($status) {
        $text = 'Status';
        switch($status){
            case 0:
                $text = "New Order";
                break;
            case 1:
                $text = "Confirmed";
                break;
            case 2:
                $text = "Pickup Assigned";
                break;
            case 3:
                $text = "Pickup Completed";
                break;
            case 4:
                $text = "Delivery Assigned";
                break;
            case 5:
                $text = "Completed";
                break;
            case 6:
                $text = "Admin Cancelled";
                break;
            case 7:
                $text = "Customer Cancelled";
                break;
        }
        return $text;
    }
}
if (!function_exists('order_status_for_customer')) {
    function order_status_for_customer($status) {
        $text = 'Status';
        switch($status){
            case 0:
                $text = "Order Received";
                break;
            case 1:
                $text = "Order Confirmed";
                break;
            case 2:
                $text = "Pickup Assigned";
                break;
            case 3:
                $text = "Pickup Completed";
                break;
            case 4:
                $text = "Delivery Assigned";
                break;
            case 5:
                $text = "Order Delivered";
                break;
            case 6:
                $text = "Admin Cancelled";
                break;
            case 7:
                $text = "Cancelled";
                break;
        }
        return $text;
    }
}

if (!function_exists('order_status_for_pickup_boy')) {
    function order_status_for_pickup_boy($status) {
        $text = 'Status';
        switch($status){
            case 0:
                $text = "New Orders";
                break;
            case 1:
                $text = "Order Confirmed";
                break;
            case 2:
                $text = "Pickup Assigned";
                break;
            case 3:
                $text = "Pickup Completed";
                break;
            case 4:
                $text = "Delivery Assigned";
                break;
            case 5:
                $text = "Delivered";
                break;
            case 6:
            case 7:
                $text = "Cancelled";
                break;
        }
        return $text;
    }
}