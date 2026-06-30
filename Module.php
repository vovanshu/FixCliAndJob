<?php

namespace FixCliAndJob;

require_once __DIR__ . '/src/TraitGeneral.php';
require_once __DIR__ . '/src/TraitModule.php';

use Laminas\Mvc\MvcEvent;
use Omeka\Module\AbstractModule;
use AdminAddon\TraitGeneral;
use AdminAddon\TraitModule;

class Module extends AbstractModule
{

    use TraitGeneral;
    use TraitModule;

    public function onBootstrap(MvcEvent $event): void
    {

        parent::onBootstrap($event);
        $this->addDefAclRules();

    }


    /**
     * Add ACL rules for this module.
     */
     protected function addDefAclRules()
     {

        $this->getAcl()
            ->allow(
                null,
                [
                    Controller\Admin\PerformJobController::class,
                ],
                [
                    'execute', 'executing'
                ]
            );

        $this->getAcl()
            ->allow(
                [
                    \Omeka\Permissions\Acl::ROLE_GLOBAL_ADMIN,
                    \Omeka\Permissions\Acl::ROLE_SITE_ADMIN
                ],
                [
                    Controller\Admin\PerformJobController::class,
                ],
                [
                    'testingloop'
                ]
            );

    }

}
