<?php

declare(strict_types = 1);

namespace Otd\SudcmsConfigBundle\Controller\Website;

use Otd\SudcmsConfigBundle\Form\ContactType;
use Sulu\Component\Content\Compat\StructureInterface;

class ContactController extends ContentController
{
    private $form = null;

    public function __construct()
    {
    }

    protected function getAttributes($attributes, ?StructureInterface $structure = null, $preview = false): array
    {
        $form = $this->createForm(ContactType::class);
        $this->form = $form;

        $attributes['form'] = $form;

        return parent::getAttributes($attributes, $structure, $preview);
    }

    public function indexAction(StructureInterface $structure, $preview = false, $partial = false)
    {
        $response = $this->renderStructure(
            $structure,
            [],
            $preview,
            $partial
        );

        $request = $this->container->get('request_stack')->getCurrentRequest();
        $this->form->handleRequest($request);
        if ($this->form->isSubmitted() && $this->form->isValid()) {
            $task = $this->form->getData();

            dd($task);
        }

        return $response;
    }
}
