<?php
namespace App\EventListener;

use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\RateLimiter\RateLimiterFactory;
use Symfony\Component\HttpFoundation\Request;

class ApiKeyListener
{
    private string $apiKey;
    private RateLimiterFactory $rateLimiterFactory;

    public function __construct(string $apiKey, RateLimiterFactory $rateLimiterFactory)
    {
        $this->apiKey = $apiKey;
        $this->rateLimiterFactory = $rateLimiterFactory;
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        $request = $event->getRequest();

        if ($request->getPathInfo() === '/filter-annonces') {
            $headerKey = $request->headers->get('x-api-key');

            if ($headerKey !== $this->apiKey) {
                $event->setResponse(new JsonResponse(['error' => 'Unauthorized'], 401));
                return;
            }

            // Apply rate limiting per API key
            $limiter = $this->rateLimiterFactory->create($headerKey);
            $limit = $limiter->consume(1);

            if (!$limit->isAccepted()) {
                $retryAfter = $limit->getRetryAfter()->getTimestamp() - time();
                $response = new JsonResponse(
                    ['error' => 'Too Many Requests. Retry after ' . $retryAfter . ' seconds.'],
                    429
                );
                $response->headers->set('Retry-After', $retryAfter);
                $event->setResponse($response);
            }
        }
    }
}
