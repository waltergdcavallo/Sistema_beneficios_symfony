<?php

namespace App\Form;

use App\Entity\Usuario;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\File;

class RegisterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $esEdicion = (bool) $options['es_edicion'];

        $passwordConstraints = [
            new Length(
                min: 8,
                minMessage: 'La contraseña debe tener al menos {{ limit }} caracteres.',
                groups: ['crear', 'editar'],
            ),
        ];

        if (!$esEdicion) {
            $passwordConstraints[] = new NotBlank(
                message: 'Ingresá una contraseña.',
                groups: ['crear'],
            );
        }

        $builder
            ->add('Nombre', NULL, [
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('Apellido', NULL, [
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('Dni', NULL, [
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('Telefono', NULL, [
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('Email', EmailType::class, [
                'label' => 'Correo electrónico',
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => $esEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña',
                'mapped' => false,
                'required' => !$esEdicion,
                'constraints' => $passwordConstraints,
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('Direccion', NULL, [
                'attr' => ['class' => 'campo-no-logueado']
            ])
            ->add('Foto', FileType::class, [
                'label' => 'Foto de perfil',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'campo-no-logueado'],
                'constraints' => [
                    new File(
                        maxSize: '2M',
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        mimeTypesMessage: 'Subí una imagen válida (JPG, PNG o WEBP).',
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Usuario::class,
            'es_edicion' => false,
            'validation_groups' => static function (FormInterface $form): array {
                $esEdicion = $form->getConfig()->getOption('es_edicion');

                return $esEdicion ? ['editar'] : ['crear'];
            },
        ]);

        $resolver->addAllowedTypes('es_edicion', 'bool');
    }
}
