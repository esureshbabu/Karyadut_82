<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * JwtAuth filter
 *
 * Register in app/Config/Filters.php:
 *
 *   public array $aliases = [
 *       ...
 *       'jwtAuth' => \App\Filters\JwtAuthFilter::class,
 *   ];
 */
class JwtAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null): mixed
    {
        $jwt = $request->getHeaderLine('Authentication')
            ?: $request->getHeaderLine('Authorization');

        $jwt = preg_replace('/^Bearer\s+/i', '', trim($jwt));

        if (empty($jwt)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => false, 'message' => 'No token provided.']);
        }

        try {
            JWT::decode($jwt, new Key(env('JWT_SECRET', 'secret'), 'HS256'));
        } catch (\Throwable $e) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => false, 'message' => 'Token has expired or is invalid.']);
        }

        return null; // allow request through
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): mixed
    {
        return null;
    }
}
