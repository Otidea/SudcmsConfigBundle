<?php

namespace Otd\SudcmsConfigBundle\Exception;

use Sulu\Component\Rest\Exception\TranslationErrorMessageExceptionInterface;

class RoleHierarchyException extends \Exception implements TranslationErrorMessageExceptionInterface
{
    private string $messageKey;

    public function __construct(string $messageKey)
    {
        $this->messageKey = $messageKey;
        parent::__construct($messageKey);
    }

    public function getMessageTranslationKey(): string
    {
        return $this->messageKey;
    }

    public function getMessageTranslationParameters(): array
    {
        return [];
    }
}
