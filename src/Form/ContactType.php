<?php

namespace Otd\SudcmsConfigBundle\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'sudcms.first_name',
                'required' => true,
                'attr' => [
                    'class' => 'form-input w-full',
                    'width' => 'half',
                    'widthNumber' => 6,
                ]
            ])
            ->add('lastName', TextType::class, [
                'label' => 'sudcms.last_name',
                'required' => true,
                'attr' => [
                    'class' => 'form-input w-full',
                    'width' => 'half',
                    'widthNumber' => 6,
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'sudcms.email',
                'required' => true,
                'attr' => [
                    'class' => 'form-input w-full',
                    'width' => 'full',
                    'widthNumber' => 12,
                ]
            ])
            ->add('message', TextareaType::class, [
                'label' => 'sudcms.message',
                'required' => true,
                'attr' => [
                    'class' => 'form-input w-full min-h-48',
                    'width' => 'full',
                    'widthNumber' => 12,
                ]
            ])
            ->add('agreeTerms', CheckboxType::class, [
                'required' => true,
                'attr' => [
                    'addClass' => 'flex justify-center items-center flex-row-reverse gap-2',
                    'class' => 'form-checkbox',
                    'width' => 'full',
                    'widthNumber' => 12,
                ],
                'label' => 'sudcms.agreeTerms_content'
            ])
            ->add('submit', SubmitType::class, [
                'attr' => ['class' => 'btn-base'],
                'label' => 'sudcms.send',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(
            [
                'data_class' => null,
                'csrf_protection' => true,
                'csrf_field_name' => '_token',
                'csrf_token_id' => 'basic_contact_form',
            ]
        );
    }
}
