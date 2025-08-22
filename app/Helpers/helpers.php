<?php
if (!function_exists('paymentStatusBadge')) {
    function paymentStatusBadge($status)
    {
        switch ($status) {
            case 'settlement':
                return '<span class="badge bg-success">Paid</span>';
            case 'pending':
                return '<span class="badge bg-warning text-dark">Pending</span>';
            case 'expire':
                return '<span class="badge bg-secondary">Expired</span>';
            case 'deny':
            case 'cancel':
                return '<span class="badge bg-danger">Failed</span>';
            default:
                return '<span class="badge bg-light text-dark">Unknown</span>';
        }
    }
}
