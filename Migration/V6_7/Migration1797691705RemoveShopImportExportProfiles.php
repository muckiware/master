<?php declare(strict_types=1);

namespace Muckiware\Master\Migration\V6_7;

use Doctrine\DBAL\ArrayParameterType;
use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Migration\MigrationStep;

/**
 * Shopware ships default import/export profiles for shop entities (product, customer, order, ...).
 * Muckidrive has no Checkout bundle and does not register the serializers for these entities,
 * so the profiles cannot work. Only the system default profiles are removed; translations are
 * removed via FK cascade, logs keep their entries with profile_id set to NULL.
 */
class Migration1797691705RemoveShopImportExportProfiles extends MigrationStep
{
    private const SHOP_SOURCE_ENTITIES = [
        'category',
        'customer',
        'newsletter_recipient',
        'order',
        'product',
        'product_configurator_setting',
        'product_cross_selling',
        'product_price',
        'promotion_discount',
        'promotion_individual_code',
    ];

    public function getCreationTimestamp(): int
    {
        return 1797691705;
    }

    public function update(Connection $connection): void
    {
        $connection->executeStatement(
            'DELETE FROM import_export_profile WHERE system_default = 1 AND source_entity IN (:entities)',
            ['entities' => self::SHOP_SOURCE_ENTITIES],
            ['entities' => ArrayParameterType::STRING]
        );
    }
}
