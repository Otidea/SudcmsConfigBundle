<?php

namespace Otd\SudcmsConfigBundle\EventListener;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsBlocksColors;
use Otd\SudcmsConfigBundle\Entity\WebsiteSettingsColors;

class WebsiteSettingsBlocksColorsListener
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function prePersist(LifecycleEventArgs $args): void
    {
        $this->setDefaultColor($args);
    }

    public function preUpdate(LifecycleEventArgs $args): void
    {
        $this->setDefaultColor($args);
    }

    private function setDefaultColor(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof WebsiteSettingsBlocksColors && $entity->getBackgroundParagraphColor() === null) {
            // Récupérer la couleur par défaut
            $defaultColor = $this->entityManager->getRepository(WebsiteSettingsColors::class)->findOneBy([]);

            if ($defaultColor) {
                $entity->setBackgroundParagraphColor($defaultColor);
            }
        }
    }
}
