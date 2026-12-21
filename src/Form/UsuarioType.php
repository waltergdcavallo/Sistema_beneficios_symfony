<?php

namespace App\Form;

use App\Entity\Usuario;
use App\Enum\UserRole;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UsuarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $esEdicion = (bool) $options['es_edicion'];
        $mostrarRol = (bool) $options['mostrar_rol'];

        $passwordConstraints = [
            new Length(
                min: 6,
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

        if ($mostrarRol) {
                $builder->add('roleEnum', EnumType::class, [
                'class' => UserRole::class,
                'label' => 'Rol',
                'required' => true,
                'choice_label' => static fn (UserRole $role): string => $role->label(),
                'placeholder' => 'Seleccioná un rol',
            ]);
        }

        $builder
            ->add('Nombre')
            ->add('Apellido')
            ->add('Dni')
            ->add('Telefono')
            ->add('Email', EmailType::class, [
                'label' => 'Correo electrónico',
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => $esEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña',
                'mapped' => false,
                'required' => !$esEdicion,
                'constraints' => $passwordConstraints,
            ])
            ->add('Direccion')
            ->add('Foto', FileType::class, [
                'label' => 'Foto de perfil',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Image(
                        maxSize: '2M',
                        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
                        mimeTypesMessage: 'Subí una imagen válida (JPG, PNG o WEBP).',
                        groups: ['crear', 'editar'],
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Usuario::class,
            'es_edicion' => false,
            'mostrar_rol' => true,
            'validation_groups' => static function (FormInterface $form): array {
                $esEdicion = $form->getConfig()->getOption('es_edicion');

                return $esEdicion ? ['editar'] : ['crear'];
            },
        ]);
        $resolver->addAllowedTypes('mostrar_rol', 'bool');
        $resolver->addAllowedTypes('es_edicion', 'bool');
    }
}
