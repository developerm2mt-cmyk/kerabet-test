<?php
/**
 * Webkul Software.
 *
 * @category   Webkul
 * @package    Webkul_StoreOptimization
 * @author     Webkul Software Private Limited
 * @copyright Webkul Software Private Limited (https://webkul.com)
 * @license    https://store.webkul.com/license.html
 */

namespace Webkul\StoreOptimization\Console\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Command class.
 */
class ImageCompress extends Command
{
    public const TYPE_ARGUMENT = 'type';
    /**
     * @var \Webkul\StoreOptimization\Model\Converter\Adapter
     */
    protected $imageAdapter;

    /**
     * @var Magento\Framework\Filesystem\Io\File
     */
    protected $file;

    /**
     * @var \Magento\Framework\Filesystem\Driver\File
     */
    protected $fileDriver;

    /**
     * @var \Webkul\StoreOptimization\Helper\Image
     */
    protected $imageConfig;

    /**
     * @param \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter
     * @param \Magento\Framework\Filesystem\Io\File $file
     * @param \Magento\Framework\Filesystem\Driver\File $fileDriver
     * @param \Webkul\StoreOptimization\Helper\Image $imageConfig
     */
    public function __construct(
        \Webkul\StoreOptimization\Model\Converter\Adapter $imageAdapter,
        \Magento\Framework\Filesystem\Io\File $file,
        \Magento\Framework\Filesystem\Driver\File $fileDriver,
        \Webkul\StoreOptimization\Helper\Image $imageConfig
    ) {
        parent::__construct();
        $this->imageAdapter = $imageAdapter;
        $this->file = $file;
        $this->fileDriver = $fileDriver;
        $this->imageConfig = $imageConfig;
    }

    /**
     * @inheritDoc
     */
    protected function configure()
    {
        $this->setName('image:compress');
        $this->setDescription('image:compress');
        $this->setDefinition([
            new InputArgument(
                self::TYPE_ARGUMENT,
                InputArgument::OPTIONAL,
                'compression type jpeg or webp'
            ),
            new InputOption(
                "path",
                '-p',
                InputArgument::OPTIONAL,
                'absolute path of the folder or image where image(s) need to be compressed'
            ),

        ]);
        parent::configure();
    }

    /**
     * @inheritDoc
     */
    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $type = $input->getArgument(self::TYPE_ARGUMENT);
        $path = $input->getOption("path");
        $systemImageCompressionType = $this->imageConfig->getImageCompressionType();
        if (!$this->imageConfig->getIsImageOptimizationEnable()) {
            throw new \InvalidArgumentException('Image compression is disabled!');
        }
        if (($type == 'webp' || $type == 'jpeg') && $systemImageCompressionType == $type) {

            if ($this->fileDriver->isDirectory($path)) {

                $files = $this->fileDriver->readDirectory($path);

                $options = [
                    'png' => [
                        'encoding' => $this->imageConfig->getImageEncoding(),
                        'near-lossless' => 60,
                        'quality' => $this->imageConfig->getImageQuality(),
                        'sharp-yuv' => true,
                    ],
                    'jpeg' => [
                        'encoding' => $this->imageConfig->getImageEncoding(),
                        'quality' => $this->imageConfig->getImageQuality(),
                        'auto-limit' => true,
                        'sharp-yuv' => true,
                    ],
                ];

                foreach ($files as $file) {
                    $mimeData = $this->getMimeType($file);
                    if (str_contains($mimeData, 'image')
                        && !str_contains($mimeData, 'webp')
                        && !str_contains($mimeData, 'gif')
                    ) {
                        $filePath = $file;
                        $destinationPath = $this->getDestinationPath($filePath, $type);
                        if ($this->fileDriver->isFile($filePath)) {
                            $this->imageAdapter->convert(
                                $filePath,
                                $destinationPath,
                                $options,
                                $type
                            );
                            $output->writeln("<info>converted image: " . $destinationPath . " </info>");
                        }
                    }
                }
            } elseif ($this->fileDriver->isFile($path)) {
                $mimeData = $this->getMimeType($file);
                if (str_contains($mimeData, 'image')
                    && !str_contains($mimeData, 'webp')
                    && !str_contains($mimeData, 'gif')
                ) {
                    $destinationPath = $this->getDestinationPath($path, $type);
                    $this->imageAdapter->convert(
                        $path,
                        $destinationPath,
                        $options,
                        $type
                    );
                }
                $output->writeln("<info>converted image: " . $destinationPath . " </info>");
                return \Magento\Framework\Console\Cli::RETURN_SUCCESS;
            } else {
                throw new \InvalidArgumentException('path is invalid');

            }
        } else {
            throw new \InvalidArgumentException(
                'Compression type should be as per configuration webp/jpeg.'
            );
        }
        return \Magento\Framework\Console\Cli::RETURN_SUCCESS;
    }

    /**
     * Get destinatio path
     *
     * @param string $path
     * @param string $type
     * @return string
     */
    public function getDestinationPath($path, $type)
    {
        $imagePathParts = $this->file->getPathInfo($path);
        return $imagePathParts['dirname'] . DIRECTORY_SEPARATOR . $imagePathParts['filename'] .
            '.' . $type;
    }
    /**
     * Get image mime type
     *
     * @param string $image
     * @return string
     */
    public function getMimeType($image)
    {
        $data = $this->fileDriver->fileGetContents($image);
        $info = getimagesizefromstring($data);
        return $info['mime'];
    }
}
