<?php declare(strict_types=1);

namespace MyPlugin;

use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Exception\PluginNotActivatedException;
use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Uuid\Uuid;
use Shopware\Core\System\CustomField\CustomFieldTypes;


class MyPlugin extends Plugin
{

    public function install(InstallContext $installContext):void
    {
        parent::install($installContext);


    }


    public function uninstall(UninstallContext $uninstallContext):void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        $connection = $this->container->get(Connection::class);
        $connection->executeUpdate('DROP TABLE IF EXISTS `mpx_color_product_data`');
        $connection->executeUpdate('DROP TABLE IF EXISTS `mpx_inspiration_data`');
        $connection->executeUpdate('DROP TABLE IF EXISTS `mpx_inspiration_translation`');


    }








}