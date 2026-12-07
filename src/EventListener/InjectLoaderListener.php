<?php

namespace Hitsteps\ContaoAnalytics\EventListener;

use Contao\CoreBundle\Monolog\ContaoContext;
use Contao\CoreBundle\Routing\ScopeMatcher;
use Hitsteps\ContaoAnalytics\Loader;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Event\ResponseEvent;

/**
 * Adds the Hitsteps loader before </head> of the website's front end pages. Never breaks a page.
 */
class InjectLoaderListener
{
    public function __construct(
        private readonly ScopeMatcher $scopeMatcher,
        private readonly ?string $code,
        private readonly ?string $envCode,
        private readonly bool $enabled,
        private readonly ?LoggerInterface $logger = null,
    ) {
    }

    public function __invoke(ResponseEvent $event): void
    {
        if (!$this->enabled || !$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $response = $event->getResponse();

        if (!$this->isPublicPage($request, $response)) {
            return;
        }

        try {
            $content = $response->getContent();

            if (!\is_string($content) || false === stripos($content, '</head>')) {
                return;
            }

            $code = $this->configuredCode();
            [$html, $reason] = Loader::inject($content, $code);

            if ('invalid_code' === $reason) {
                $this->log('' === $code
                    ? 'no tracking code is configured (hitsteps.code or HITSTEPS_CODE); no tracking code was added'
                    : 'the configured tracking code is not a Hitsteps site code; no tracking code was added');

                return;
            }

            if (null !== $reason) {
                return;
            }

            $response->setContent($html);

            if ($response->headers->has('Content-Length')) {
                $response->headers->set('Content-Length', (string) \strlen($html));
            }
        } catch (\Throwable $e) {
            $this->log('tracking code skipped: '.$e->getMessage());
        }
    }

    /** A successful HTML page of the front end: not the back end, not the preview, not a download. */
    private function isPublicPage(Request $request, Response $response): bool
    {
        if (!$this->scopeMatcher->isFrontendRequest($request) || $request->attributes->get('_preview', false)) {
            return false;
        }

        if ($response instanceof BinaryFileResponse || $response instanceof StreamedResponse || !$response->isSuccessful()) {
            return false;
        }

        if (str_contains(strtolower((string) $response->headers->get('Content-Disposition')), 'attachment')) {
            return false;
        }

        $type = strtolower(trim(explode(';', (string) $response->headers->get('Content-Type'))[0]));

        return 'text/html' === $type || 'application/xhtml+xml' === $type;
    }

    /** The `hitsteps.code` setting, else the HITSTEPS_CODE environment variable. */
    private function configuredCode(): string
    {
        $code = trim((string) $this->code);

        return '' !== $code ? $code : trim((string) $this->envCode);
    }

    /** One line in the Contao system log, only for configuration problems. */
    private function log(string $message): void
    {
        $this->logger?->warning('Hitsteps Analytics: '.$message, [
            'contao' => new ContaoContext(__METHOD__, ContaoContext::ERROR),
        ]);
    }
}
