<?php

declare(strict_types=1);

namespace App\Libraries;

use Google\Client as GoogleClient;

/**
 * Firebase FCM Library — CI4
 *
 * Wraps Firebase Cloud Messaging v1 HTTP API.
 * Registered as a CI4 service so it can be called via service('firebase').
 *
 * Usage:
 *   $firebase = service('firebase');
 *   $firebase->sendPush($deviceId, 'Title', 'Body message', 1);
 *   $firebase->send_push(null, [$deviceId], 'Body', 'Title', 1);
 *
 * Register in app/Config/Services.php:
 *   public static function firebase(bool $getShared = true): \App\Libraries\Firebase
 *   {
 *       if ($getShared) return static::getSharedInstance('firebase');
 *       return new \App\Libraries\Firebase();
 *   }
 */
class Firebase
{
    // FCM v1 endpoint — replace project ID if it changes
    private const FCM_ENDPOINT = 'https://fcm.googleapis.com/v1/projects/karyaduttechno/messages:send';
    private const FCM_SCOPE     = 'https://www.googleapis.com/auth/firebase.messaging';

    private string $accessToken = '';

    public function __construct()
    {
        $this->accessToken = $this->fetchAccessToken();
    }

    // ── Token ─────────────────────────────────────────────────────────────────

    /**
     * Fetch a short-lived OAuth2 access token using the service account key.
     */
    private function fetchAccessToken(): string
    {
        $keyPath = ROOTPATH . env('FIREBASE_SERVICE_ACCOUNT_PATH', 'karyaduttechno-firebase-adminsdk.json');

        if (! file_exists($keyPath)) {
            log_message('error', "Firebase: service account key not found at {$keyPath}");
            return '';
        }

        try {
            $client = new GoogleClient();
            $client->setAuthConfig($keyPath);
            $client->addScope(self::FCM_SCOPE);
            $client->useApplicationDefaultCredentials();

            $token = $client->fetchAccessTokenWithAssertion();

            if (isset($token['error'])) {
                log_message('error', 'Firebase token error: ' . ($token['error_description'] ?? $token['error']));
                return '';
            }

            return $token['access_token'] ?? '';
        } catch (\Throwable $e) {
            log_message('error', 'Firebase fetchAccessToken exception: ' . $e->getMessage());
            return '';
        }
    }

    // ── Public API ────────────────────────────────────────────────────────────

    /**
     * Send a push to one device token.
     * Compatible with the CI3 sendPush() signature.
     *
     * @param  int|string $page  Optional deep-link page number
     */
    public function sendPush(
        string     $deviceId,
        string     $title,
        string     $body,
        int        $type = 1,
        int|string $page = ''
    ): string {
        if (empty($deviceId)) {
            return 'skipped: empty device_id';
        }

        $payload = $this->buildPayload($deviceId, $title, $body, $type, $page !== '' ? (string) $page : null);
        $result  = $this->post($payload);

        if ($result['success']) {
            return 'Sent';
        }

        $errMsg = $result['response']['error']['message'] ?? 'Unknown error';
        log_message('error', "Firebase sendPush failed [{$result['httpCode']}]: {$errMsg}");
        return 'Failed - ' . $errMsg;
    }

    /**
     * Send a push to one or more device tokens (loops internally).
     * Compatible with the CI3 send_push() signature.
     *
     * @param  int|null   $redirect  Deep-link page number, or null
     * @param  string[]   $deviceIds Array of FCM device tokens
     * @param  string     $msg       Notification body
     * @param  string     $title     Notification title
     * @param  int        $type      1 = customer, 2 = vendor
     * @return array                 Array of per-device result arrays
     */
    public function send_push(
        int|null $redirect,
        array    $deviceIds,
        string   $msg,
        string   $title,
        int      $type = 1
    ): array {
        $responses = [];

        foreach ($deviceIds as $deviceId) {
            if (empty($deviceId)) {
                continue;
            }

            $payload       = $this->buildPayload($deviceId, $title, $msg, $type, $redirect !== null ? (string) $redirect : null);
            $responses[]   = $this->post($payload);
        }

        return $responses;
    }

    /**
     * Send to a single token — lower-level method kept for
     * compatibility with places that call sendFCM() directly.
     */
    public function sendFCM(
        int|null $redirect,
        string   $deviceId,
        string   $msg,
        string   $title,
        int      $type = 1
    ): array {
        if (empty($deviceId)) {
            return ['success' => false, 'error' => 'empty device_id'];
        }

        $payload = $this->buildPayload($deviceId, $title, $msg, $type, $redirect !== null ? (string) $redirect : null);
        return $this->post($payload);
    }

    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Build the FCM v1 message payload array.
     */
    private function buildPayload(
        string  $deviceId,
        string  $title,
        string  $body,
        int     $type,
        ?string $pageNo = null
    ): array {
        $payload = [
            'message' => [
                'token'        => $deviceId,
                'notification' => [
                    'title' => $title,
                    'body'  => $body,
                ],
                'data' => [
                    'title' => 'data title',
                    'body'  => $body,
                    'type'  => (string) $type,
                ],
            ],
        ];

        if ($pageNo !== null) {
            $payload['message']['data']['page_no'] = $pageNo;
        }

        return $payload;
    }

    /**
     * Execute one POST to the FCM v1 endpoint.
     *
     * @return array{success: bool, httpCode?: int, messageId?: string, error?: string, response?: array}
     */
    private function post(array $payload): array
    {
        if (empty($this->accessToken)) {
            return ['success' => false, 'error' => 'No access token available'];
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => self::FCM_ENDPOINT,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->accessToken,
            ],
        ]);

        $response  = curl_exec($curl);
        $httpCode  = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            log_message('error', 'Firebase cURL error: ' . $curlError);
            return ['success' => false, 'error' => 'cURL error: ' . $curlError];
        }

        $decoded = json_decode($response, true) ?? [];

        if ($httpCode === 200 && isset($decoded['name'])) {
            return [
                'success'   => true,
                'messageId' => $decoded['name'],
                'response'  => $decoded,
            ];
        }

        $errMsg = $decoded['error']['message'] ?? 'Unknown FCM error';
        log_message('error', "Firebase post failed [{$httpCode}]: {$errMsg}");

        return [
            'success'  => false,
            'httpCode' => $httpCode,
            'error'    => $errMsg,
            'response' => $decoded,
        ];
    }
}
