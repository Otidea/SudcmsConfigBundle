<?php

namespace Otd\SudcmsConfigBundle\Preview;

use Doctrine\ORM\EntityManagerInterface;
use JMS\Serializer\SerializerInterface;
use Sulu\Bundle\ContactBundle\Admin\ContactAdmin;
use Sulu\Bundle\PreviewBundle\Preview\Object\PreviewObjectProviderInterface;
use Sulu\Component\Content\Document\Extension\ExtensionContainer;
use Symfony\Component\PropertyAccess\PropertyAccess;

class ContactContentObjectProvider implements PreviewObjectProviderInterface
{
    public function __construct(
        private string $contactClass,
        private readonly EntityManagerInterface $entityManager,
        private readonly SerializerInterface $serializer,
    ) {
    }

    public function getObject($id, $locale)
    {
        // load the object by id
        return $this->entityManager->find($this->contactClass, $id);
    }

    public function getId($object)
    {
        return $object->getId();
    }

    public function setValues($object, $locale, array $data)
    {
        // TODO: Implement setValues() method.
    }

    public function setContext($object, $locale, array $context)
    {
        if (\array_key_exists('template', $context)) {
            $object->setStructureType($context['template']);
        }

        return $object;
    }

    public function serialize($object)
    {
        return serialize($object);
    }

    public function deserialize($serializedObject, $objectClass)
    {
        return unserialize($serializedObject);
    }

    public function getSecurityContext($id, $locale): ?string
    {
        return ContactAdmin::CONTACT_SECURITY_CONTEXT;
    }
}
