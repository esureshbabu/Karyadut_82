<?php

declare(strict_types=1);

namespace App\Modules\Api\Controllers;

use CodeIgniter\Controller;
// use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Base REST controller for all API modules.
 *
 * Responsibilities:
 *  - JSON content-type on every response
 *  - Unified $this->apiResponse() / $this->apiError() helpers
 *  - JWT issue (getJwt) and validation (validateJwt / $this->authUser)
 *  - Structured API request logging to `api_logs` table
 */
abstract class RestController extends Controller
{
    // protected IncomingRequest $request;
    protected \stdClass|null  $authUser = null;   // set by validateJwt()

    // ── Boot ──────────────────────────────────────────────────────────────────

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        $this->response->setContentType('application/json');
    }

    // ── Response helpers ─────────────────────────────────────────────────────

    /**
     * Send a successful JSON response.
     *
     * @param  mixed  $data
     * @param  string $message
     * @param  int    $statusCode  HTTP status code
     */
    protected function apiResponse(
        mixed  $data    = null,
        string $message = 'Success',
        int    $statusCode = 200
    ): ResponseInterface {
        $payload = ['status' => true, 'message' => $message];

        if ($data !== null) {
            $payload['response'] = $data;
        }

        $this->logRequest($payload);

        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON($payload);
    }

    /**
     * Send an error JSON response.
     */
    protected function apiError(
        string $message    = 'An error occurred',
        int    $statusCode = 400,
        mixed  $extra      = null
    ): ResponseInterface {
        $payload = ['status' => false, 'message' => $message];

        if ($extra !== null) {
            $payload['response'] = $extra;
        }

        $this->logRequest($payload);

        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON($payload);
    }

    // ── JWT ──────────────────────────────────────────────────────────────────

    /**
     * Issue a signed JWT for the given payload.
     */
    protected function getJwt(array $data): string
    {
        $token = array_merge([
            'iss' => base_url(),
            'nbf' => time(),
            'iat' => time(),
        ], $data);

        return JWT::encode($token, env('JWT_SECRET', 'secret'), 'HS256');
    }

    /**
     * Validate the JWT from the Authorization header.
     * On success: populates $this->authUser and returns true.
     * On failure: sends 401 and returns false  ← callers must `return` immediately.
     */
    protected function validateJwt(): bool
    {
        try {
            $jwt = $this->request->getHeaderLine('Authentication')
                ?: $this->request->getHeaderLine('Authorization');

            $jwt = preg_replace('/^Bearer\s+/i', '', trim($jwt));

            if (empty($jwt)) {
                throw new \UnexpectedValueException('No token provided');
            }

            $this->authUser = JWT::decode(
                $jwt,
                new Key(env('JWT_SECRET', 'secret'), 'HS256')
            );

            return true;
        } catch (\UnexpectedValueException|\Firebase\JWT\ExpiredException $e) {
            $this->response
                ->setStatusCode(401)
                ->setJSON(['status' => false, 'message' => 'Token has expired.'])
                ->send();
            exit;
        } catch (\Exception $e) {
            $this->response
                ->setStatusCode(401)
                ->setJSON(['status' => false, 'message' => $e->getMessage()])
                ->send();
            exit;
        }
    }

    // ── Validation helper ────────────────────────────────────────────────────

    /**
     * Run CI4 validation and return the first error string on failure,
     * or null on success.
     */
    protected function validateInput(array $rules, array $messages = []): ?string
    {
        $validation = \Config\Services::validation();
        $validation->reset();
        $validation->setRules($rules, $messages);

        if (! $validation->withRequest($this->request)->run()) {
            $errors = $validation->getErrors();
            return implode(' ', array_values($errors));
        }

        return null;
    }

    // ── Logging ───────────────────────────────────────────────────────────────

    private function logRequest(array $responsePayload = []): void
    {
        try {
            $db = db_connect();
            $db->table('api_logs')->insert([
                'method'          => strtoupper($this->request->getMethod()),
                'endpoint'        => $this->request->getUri()->getPath(),
                'request_payload' => json_encode([
                    'get'   => $this->request->getGet(),
                    'post'  => $this->request->getPost(),
                    'files' => $_FILES,
                ]),
                'response'        => json_encode($responsePayload),
                'ip_address'      => $this->request->getIPAddress(),
                'user_agent'      => $this->request->getUserAgent()->getAgentString(),
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable) {
            // Never let logging break the response
        }
    }
}
