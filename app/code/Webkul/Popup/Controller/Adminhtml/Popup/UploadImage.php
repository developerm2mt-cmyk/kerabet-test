<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_Popup
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\Popup\Controller\Adminhtml\Popup;

use \Magento\Backend\App\Action;
use Magento\Framework\Json\Helper\Data as JsonHelper;

class UploadImage extends Action
{
    /**
     * @var \Magento\Framework\Filesystem
     */
    protected $_mediaDirectory;

    /**
     * @var \Magento\MediaStorage\Model\File\UploaderFactory
     */
    protected $_fileUploaderFactory;

    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    public $_storeManager;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param JsonHelper $jsonHelper
     * @param \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory
     * @param \Magento\Framework\Filesystem $filesystem
     * @param \Magento\MediaStorage\Model\File\UploaderFactory $fileUploaderFactory
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     */

    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        JsonHelper $jsonHelper,
        \Magento\Framework\Controller\Result\JsonFactory $resultJsonFactory,
        \Magento\Framework\Filesystem $filesystem,
        \Magento\MediaStorage\Model\File\UploaderFactory $fileUploaderFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        parent::__construct($context);
        $this->jsonHelper = $jsonHelper;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->_mediaDirectory = $filesystem->getDirectoryWrite(\Magento\Framework\App\Filesystem\DirectoryList::MEDIA);
        $this->_fileUploaderFactory = $fileUploaderFactory;
        $this->_storeManager = $storeManager;
    }

    /**
     * Execute
     *
     * @return \Magento\Framework\View\Result\PageFactory
     */
    public function execute()
    {
        $message = "";
        $newFileName = "";
        $error = false;
        $data = [];
        try {
            $target = $this->_mediaDirectory->getAbsolutePath('popup/');
            $uploader = $this->_fileUploaderFactory->create(['fileId' => 'file']);
            $_fileType = $uploader->getFileExtension();
            $newFileName = uniqid().'.'.$_fileType;
            /** Allowed extension types */
            $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png']);
            /** rename file name if already exists */
            $uploader->setAllowRenameFiles(true);
            $result = $uploader->save($target, $newFileName); //Use this if you want to change your file name
            if ($result['file']) {
                $_mediaUrl = $this->_storeManager->getStore()
                ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
                $_src = $_mediaUrl.'popup/'.$newFileName;
                $error = false;
                $message = "File has been successfully uploaded";
                $data = ['filename' => $newFileName,
                'path' => $_mediaUrl.'popup/'.$newFileName,
                'fileType' => $_fileType];
            }

        } catch (\Exception $e) {
            $error = true;
            $message = $e->getMessage();
        }
        $resultJson = $this->resultJsonFactory->create();
        return $resultJson->setData([
                    'message' => $message,
                    'data' => $data,
                    'error' => $error
        ]);
    }
}
