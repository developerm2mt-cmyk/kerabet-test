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

namespace Webkul\ScheduledImport\Observer;

use Magento\Framework\Event\ObserverInterface;
use \Magento\Framework\App\Filesystem\DirectoryList;

class CleanImages implements ObserverInterface
{
    protected $productFactory;
    protected $filesystem;
    protected $file;

    public function __construct(
        \Magento\Catalog\Model\ProductFactory $productFactory,
        \Magento\Framework\Filesystem\Driver\File $file,
        \Magento\Framework\Filesystem $filesystem
    ) {
        $this->productFactory = $productFactory;
        $this->filesystem = $filesystem;
        $this->file = $file;
    }

    /**
     * execute
     * @param Magento\Framework\Event\Observer $observer
     * @return void
     */
    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        try {
            $mediaDirectory = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA);
            $mediaRootDir = $mediaDirectory->getAbsolutePath();
            $productMediaDir = $mediaRootDir.'catalog/product';
            $productIds = $observer->getIdsToDelete();

            if (!empty($productIds)) {
                $collection = $this->productFactory->create()->getCollection()
                    ->addFieldToFilter('entity_id', ['in' => $productIds])
                    ->addFieldToSelect(['image', 'small_image', 'thumbnail', 'swatch_image']);

                foreach ($collection as $product) {
                    $imagePath = $productMediaDir.$product->getImage();
                    if ($this->file->isExists($imagePath) && $this->file->isFile($imagePath)) {
                        $this->file->deleteFile($imagePath);
                    }

                    $imagePath = $productMediaDir.$product->getSmallImage();
                    if ($this->file->isExists($imagePath) && $this->file->isFile($imagePath)) {
                        $this->file->deleteFile($imagePath);
                    }

                    $imagePath = $productMediaDir.$product->getThumbnail();
                    if ($this->file->isExists($imagePath) && $this->file->isFile($imagePath)) {
                        $this->file->deleteFile($imagePath);
                    }

                    $imagePath = $productMediaDir.$product->getSwatchImage();
                    if ($this->file->isExists($imagePath) && $this->file->isFile($imagePath)) {
                        $this->file->deleteFile($imagePath);
                    }
                }
            }
        } catch (\Exception $e) {
            $e->getMessage();
        }
    }
}
