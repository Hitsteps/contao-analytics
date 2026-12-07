<?php

namespace Hitsteps\ContaoAnalytics\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Hitsteps\ContaoAnalytics\HitstepsAnalyticsBundle;

/**
 * Registers the bundle in the Contao Managed Edition.
 */
class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(HitstepsAnalyticsBundle::class)->setLoadAfter([ContaoCoreBundle::class]),
        ];
    }
}
