<?php

declare(strict_types=1);

namespace App\Modules\VendorApi\Controllers;

use App\Modules\VendorApi\Models\PaymentModel;
use App\Modules\Api\Controllers\RestController;
use CodeIgniter\HTTP\ResponseInterface;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

/**
 * PaymentController – Razorpay payment endpoints
 *
 * All routes require JWT auth except `webhook`.
 *
 * Routes (inside `vendor_api/payment` group, filter = jwtAuth except webhook):
 *
 *   GET|POST  vendor_api/payment/create_order
 *   POST      vendor_api/payment/verify
 *   POST      vendor_api/payment/webhook   (no JWT — Razorpay server-to-server)
 *   GET       vendor_api/payment/history
 */
class PaymentController extends RestController
{
    private PaymentModel $paymentModel;
    private Api $razorpay;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->paymentModel = new PaymentModel();

        $this->razorpay = new Api(
            env('RAZORPAY_KEY_ID'),
            env('RAZORPAY_KEY_SECRET')
        );
    }

    // ── Create order ──────────────────────────────────────────────────────────

    public function createOrder(): ResponseInterface
    {
        $this->validateJwt();

        $vendorId = (int) $this->authUser->user_id;
        $amount   = $this->paymentModel->getSubscriptionAmount();
        $currency = env('RAZORPAY_CURRENCY', 'INR');
        $receipt  = 'order_' . time();

        if ($amount <= 0) {
            return $this->apiError('Invalid amount.', 400);
        }

        try {
            $order = $this->razorpay->order->create([
                'amount'          => $amount * 100,
                'currency'        => $currency,
                'receipt'         => $receipt,
                'payment_capture' => 1,
            ]);

            $this->paymentModel->saveOrder([
                'razorpay_order_id' => $order['id'],
                'amount'            => $amount * 100,
                'currency'          => $currency,
                'receipt'           => $receipt,
                'status'            => 'created',
                'user_id'           => $vendorId,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);

            return $this->apiResponse([
                'order_id' => $order['id'],
                'amount'   => $amount * 100,
                'currency' => $currency,
                'key_id'   => env('RAZORPAY_KEY_ID'),
            ]);
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage(), 500);
        }
    }

    // ── Verify payment ────────────────────────────────────────────────────────

    public function verify(): ResponseInterface
    {
        $this->validateJwt();

        $input = json_decode($this->request->getBody(), true) ?? [];

        $orderId   = $input['razorpay_order_id']   ?? '';
        $paymentId = $input['razorpay_payment_id'] ?? '';
        $signature = $input['razorpay_signature']  ?? '';

        if (! $orderId || ! $paymentId || ! $signature) {
            return $this->apiError('Missing parameters.', 400);
        }

        try {
            $this->razorpay->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
            ]);

            $this->paymentModel->updateOrder($orderId, [
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature'  => $signature,
                'status'              => 'paid',
                'paid_at'             => date('Y-m-d H:i:s'),
            ]);

            $order = $this->paymentModel->getOrder($orderId);
            $this->paymentModel->createSubscription(
                (int) $order['user_id'],
                (int) $order['id']
            );

            return $this->apiResponse(null, 'Payment verified successfully.');
        } catch (SignatureVerificationError) {
            $this->paymentModel->updateOrder($orderId, ['status' => 'failed']);
            return $this->apiError('Invalid signature.', 400);
        } catch (\Throwable $e) {
            return $this->apiError($e->getMessage(), 500);
        }
    }

    // ── Webhook (no JWT — called by Razorpay) ─────────────────────────────────

    public function webhook(): ResponseInterface
    {
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET', '');
        $payload       = $this->request->getBody();
        $signature     = $this->request->getHeaderLine('X-Razorpay-Signature');

        try {
            $this->razorpay->utility->verifyWebhookSignature($payload, $signature, $webhookSecret);

            $event = json_decode($payload, true);

            if (($event['event'] ?? '') === 'payment.captured') {
                $payment = $event['payload']['payment']['entity'];
                $this->paymentModel->updateOrder($payment['order_id'], [
                    'status'  => 'captured',
                    'paid_at' => date('Y-m-d H:i:s'),
                ]);
            }

            return $this->response->setStatusCode(200)->setJSON(['status' => 'ok']);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    // ── Payment history ───────────────────────────────────────────────────────

    public function paymentHistory(): ResponseInterface
    {
        $this->validateJwt();

        $vendorId = (int) $this->authUser->user_id;
        $filters  = [
            'status'    => $this->request->getGet('status')    ?? '',
            'from_date' => $this->request->getGet('from_date') ?? '',
            'to_date'   => $this->request->getGet('to_date')   ?? '',
            'limit'     => (int) ($this->request->getGet('limit')  ?? 10),
            'offset'    => (int) ($this->request->getGet('offset') ?? 0),
        ];

        return $this->apiResponse([
            'data'    => $this->paymentModel->getPaymentHistory($vendorId, $filters),
            'summary' => $this->paymentModel->getPaymentSummary($vendorId),
            'total'   => $this->paymentModel->getPaymentHistoryCount($vendorId, $filters),
        ], 'Success');
    }
}