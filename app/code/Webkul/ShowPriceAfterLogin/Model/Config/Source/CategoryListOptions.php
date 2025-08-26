<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ShowPriceAfterLogin
 * @author    Webkul Software Private Limited
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */

namespace Webkul\ShowPriceAfterLogin\Model\Config\Source;

/**
 * ShowPriceAfterLogin CategoryListOptions.
 *
 * @author      Webkul Software
 */
use Magento\Framework\Option\ArrayInterface;
use Magento\Catalog\Helper\Category;

class CategoryListOptions implements ArrayInterface
{
    /**
     * @var \Magento\Catalog\Helper\Category
     * @return array
     */
    protected $_categoryHelper;

    /**
     * @var \Magento\Catalog\Model\CategoryRepository
     * @return array
     */
    protected $categoryRepository;

    /**
     * __construct function
     *
     * @param \Magento\Catalog\Helper\Category                  $catalogCategory
     * @param \Magento\Catalog\Model\CategoryRepository         $categoryRepository
     */
    public function __construct(
        \Magento\Catalog\Helper\Category $catalogCategory,
        \Magento\Catalog\Model\CategoryRepository $categoryRepository
    ) {
        $this->_categoryHelper = $catalogCategory;
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Return categories helper
     *
     * @param boolean $sorted
     * @param boolean $asCollection
     * @param boolean $toLoad
     */
    public function getStoreCategories($sorted = false, $asCollection = false, $toLoad = true)
    {
        return $this->_categoryHelper->getStoreCategories($sorted, $asCollection, $toLoad);
    }

    /**
     * Option getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $arr = $this->toArray();
        $ret = [];
        if (isset($arr) && $arr) {
            foreach ($arr as $key => $value) {

                $ret[] = [
                    'value' => $key,
                    'label' => $value
                ];
            }
        }

        return $ret;
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toArray()
    {

        $categories = $this->getStoreCategories(true, false, true);
        $categoryList = $this->renderCategories($categories);
        return $categoryList;
    }


    /**
     * Render category list options in "key-value" format
     *
     * @param array $_categories
     * @return array
     */
    public function renderCategories($_categories)
    {
        foreach ($_categories as $category) {
            $i = 0;
            $this->categoryList[$category->getEntityId()] = __($category->getName());   // Main categories
            $list = $this->renderSubCat($category, $i);
        }
        return isset($this->categoryList) ? $this->categoryList: [];
    }

    /**
     * Render sub category list options in key-value format.
     *
     * @param array $cat
     * @param array $j
     */
    public function renderSubCat($cat, $j)
    {
        $categoryObj = $this->categoryRepository->get($cat->getId());
        $level = $categoryObj->getLevel();
        $arrow = str_repeat("---", $level-1);
        $subcategories = $categoryObj->getChildrenCategories();

        foreach ($subcategories as $subcategory) {
            $this->categoryList[$subcategory->getEntityId()] = __($arrow.$subcategory->getName());

            if ($subcategory->hasChildren()) {

                $this->renderSubCat($subcategory, $j);

            }
        }

        return $this->categoryList;
    }
}
