<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ScheduledImport
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\ScheduledImport\Model;

use Symfony\Component\Process\PhpExecutableFinder;
use Magento\Framework\Shell;

class ScheduledCron
{
    /**
     * @var [type]
     */
    protected $logger;

    /**
     * @var $phpExecutableFinder
     */
    protected $phpExecutableFinder;

    /**
     * @var $shellBackground
     */
    protected $shellBackground;

    /**
     * @param \Psr\Log\LoggerInterface $logger
     * @param PhpExecutableFinder $phpExecutableFinder
     * @param Shell $shellBackground
     */
    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        PhpExecutableFinder $phpExecutableFinder,
        Shell $shellBackground
    ) {
        $this->logger = $logger;
        $this->phpExecutableFinder = $phpExecutableFinder;
        $this->shellBackground = $shellBackground;
    }

    /**
     * Do reindex and clean cache
     *
     * @return void
     */
    public function doReindexAndCleanCache()
    {
        $php = $this->phpExecutableFinder->find() ?: 'php';

        // It was used for SITEGROUND server as the php versions were different for web and command line
        // if (stripos($php, 'php-cli') === false) {
        //     $php = str_replace('/bin/php', '/bin/php-cli', $php);
        // }

        $this->logger->info("indexer reindex start");
        $command = $php . ' ' . BP . '/bin/magento indexer:reindex';
        $this->shellBackground->execute($command);

        $this->logger->info("cache flush start");
        $command = $php . ' ' . BP . '/bin/magento cache:flush';
        $this->shellBackground->execute($command);

        $this->logger->info("cache clean start");
        $command = $php . ' ' . BP . '/bin/magento cache:clean';
        $this->shellBackground->execute($command);
    }
}
