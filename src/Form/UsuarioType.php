<?php

namespace App\Form;

use App\Entity\Usuario;
use App\Enum\UserRole;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;

class UsuarioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $esEdicion = (bool) $options['es_edicion'];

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

        $builder
            ->add('Nombre')
            ->add('Apellido')
            ->add('Dni')
            ->add('Telefono')
            ->add('email', EmailType::class, [
                'label' => 'Correo electrónico',
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => $esEdicion ? 'Nueva contraseña (opcional)' : 'Contraseña',
                'mapped' => false,
                'required' => !$esEdicion,
                'constraints' => $passwordConstraints,
            ])
            ->add('Direccion')
            ->add('rol', EnumType::class, [
                'class' => UserRole::class,
                'label' => 'Rol',
                'choice_label' => static fn (UserRole $role): string => $role->label(),
            ])
            ->add('Foto')
        ;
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
