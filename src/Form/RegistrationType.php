<?php

namespace Otd\SudcmsConfigBundle\Form;

use Otd\SudcmsConfigBundle\Entity\Contact;
use Sulu\Bundle\SecurityBundle\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class RegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('username', TextType::class, [
            'attr' => [
                'class' => 'form-input',
            ],
        ]);
        $builder->add('email', EmailType::class, [
            'attr' => [
                'class' => 'form-input',
            ],
        ]);
        $builder->add('plainPassword', PasswordType::class, [
            'mapped' => false,
            'attr' => [
                'class' => 'form-input',
            ],
        ]);
        $builder->add('firstName', TextType::class, [
            'property_path' => 'contact.firstName',
            'attr' => [
                'class' => 'form-input',
            ],
        ]);

        $builder->add('lastName', TextType::class, [
            'property_path' => 'contact.lastName',
            'attr' => [
                'class' => 'form-input',
            ],
        ]);
        $builder->add('submit', SubmitType::class, [
            'attr' => [
                'class' => 'btn-base',
            ],
            'label' => 'sudcms.register',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(
            [
                'data_class' => User::class,
                'validation_groups' => ['registration'],
                'empty_data' => function (FormInterface $form) {
                    $user = new User();
                    $user->setContact(new Contact());

                    return $user;
                }
            ]
        );
    }
}
