<?php
/**
 * Webkul Software.
 *
 * @category  Webkul
 * @package   Webkul_ImportPos
 * @author    Webkul
 * @copyright Copyright (c) Webkul Software Private Limited (https://webkul.com)
 * @license   https://store.webkul.com/license.html
 */
namespace Webkul\ImportPos\Setup\Patch\Data;

use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Eav\Model\Config;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Customer\Model\Customer;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;

/**
 * Class InstallCustomerAttributes
 */
class InstallCustomerAttributes implements DataPatchInterface
{
    /**
     * @var \Magento\Framework\Setup\ModuleDataSetupInterface
     */
    private $moduleDataSetup;

    /**
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * InstallDownloadableAttributes constructor.
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param EavSetupFactory $eavSetupFactory
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory,
        Config $eavConfig,
        CustomerSetupFactory $customerSetupFactory,
        AttributeSetFactory $attributeSetFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->eavConfig = $eavConfig;
        $this->customerSetupFactory = $customerSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
    }

    /**
     * {@inheritdoc}
     */
    public function apply()
    {
        /** @var EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        $customerSetup = $this->customerSetupFactory->create(['setup' => $this->moduleDataSetup]);
        $customerEntity = $customerSetup->getEavConfig()->getEntityType('customer');
        $attributeSetId = $customerEntity->getDefaultAttributeSetId();
        $attributeSet = $this->attributeSetFactory->create();
        $attributeGroupId = $attributeSet->getDefaultGroupId($attributeSetId);
        /**
         * Add attributes to the eav/attribute table
         */
        $customerSetup->addAttribute(
            Customer::ENTITY,
            'ruc',
            [
                'type' => 'varchar',
                'label' => 'RUC',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => true,
                'user_defined' => 1,
                'sort_order' => 90,
                'position' => 90,
                'system' => 0
            ]
        );

        $rucAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'ruc')
            ->addData(
                [
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $rucAttribute->save();

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'client_code',
            [
                'type' => 'varchar',
                'label' => 'Código del cliente',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => true,
                'user_defined' => 1,
                'sort_order' => 100,
                'position' => 100,
                'system' => 0
            ]
        );
        $clientCodeAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'client_code')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $clientCodeAttribute->save();

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'tipo_canaldistribucionid',
            [
                'type' => 'varchar',
                'label' => 'Tipo Canal Distribucion ID',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 110,
                'position' => 110,
                'system' => 0
            ]
        );
        $distributionIdAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'tipo_canaldistribucionid')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $distributionIdAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'cupo',
            [
                'type' => 'varchar',
                'label' => 'Cupo',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 120,
                'position' => 120,
                'system' => 0
            ]
        );
        $cupoAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'cupo')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $cupoAttribute->save();
        /** end */


        $customerSetup->addAttribute(
            Customer::ENTITY,
            'vendedor_interno',
            [
                'type' => 'varchar',
                'label' => 'Vendedor Interno',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 140,
                'position' => 140,
                'system' => 0
            ]
        );
        $vendedorInternoAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'vendedor_interno')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $vendedorInternoAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'vendedor_externo',
            [
                'type' => 'varchar',
                'label' => 'Vendedor Externo',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 150,
                'position' => 150,
                'system' => 0
            ]
        );
        $vendedorExternoAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'vendedor_externo')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $vendedorExternoAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'email_vendedor_externo',
            [
                'type' => 'varchar',
                'label' => 'Email Vendedor Externo',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 160,
                'position' => 160,
                'system' => 0
            ]
        );
        $emailVendedorExternoAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'email_vendedor_externo')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $emailVendedorExternoAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'email_vendedor_interno',
            [
                'type' => 'varchar',
                'label' => 'Email Vendedor Interno',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 170,
                'position' => 170,
                'system' => 0
            ]
        );
        $emailVendedorInternoAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'email_vendedor_interno')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $emailVendedorInternoAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'categoria_cliente_web_id',
            [
                'type' => 'varchar',
                'label' => 'Categoria Cliente Web ID',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 180,
                'position' => 180,
                'system' => 0
            ]
        );
        $categoriaClienteWebIDAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'categoria_cliente_web_id')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $categoriaClienteWebIDAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'tipo_identificacion',
            [
                'type' => 'varchar',
                'label' => 'Tipo Identificacion',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 190,
                'position' => 190,
                'system' => 0
            ]
        );
        $tipoIdentificacionAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'tipo_identificacion')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $tipoIdentificacionAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'oficial',
            [
                'type' => 'varchar',
                'label' => 'Oficial',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 200,
                'position' => 200,
                'system' => 0
            ]
        );
        $oficialAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'oficial')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $oficialAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'recaudador',
            [
                'type' => 'varchar',
                'label' => 'Recaudador',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 210,
                'position' => 210,
                'system' => 0
            ]
        );
        $recaudadorAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'recaudador')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $recaudadorAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'territorio',
            [
                'type' => 'varchar',
                'label' => 'Territorio',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 220,
                'position' => 220,
                'system' => 0
            ]
        );
        $territorioAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'territorio')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $territorioAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'saldo',
            [
                'type' => 'varchar',
                'label' => 'Saldo',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 230,
                'position' => 230,
                'system' => 0
            ]
        );
        $saldoAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'saldo')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $saldoAttribute->save();
        /** end */

        $customerSetup->addAttribute(
            Customer::ENTITY,
            'cupo_disponible',
            [
                'type' => 'varchar',
                'label' => 'Cupo Disponible',
                'input' => 'text',
                'class' => '',
                'visible' => true,
                'required' => false,
                'user_defined' => 1,
                'sort_order' => 240,
                'position' => 240,
                'system' => 0
            ]
        );
        $cupoDisponibleAttribute = $customerSetup->getEavConfig()
            ->getAttribute(Customer::ENTITY, 'cupo_disponible')
            ->addData(
                [
                    'source_model' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms'=> ['adminhtml_customer', 'customer_account_create']
                ]
            );
        $cupoDisponibleAttribute->save();
        /** end */
    }

    /**
     * {@inheritdoc}
     */
    public static function getDependencies()
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function getAliases()
    {
        return [];
    }
}
