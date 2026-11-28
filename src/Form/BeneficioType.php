<?php

namespace App\Form;

use App\Entity\Beneficio;
use App\Entity\Producto;
use App\Entity\Usuario;
use App\Enum\Status;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BeneficioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Nombre')
            ->add('Fecha_inicio')
            ->add('Fecha_fin')
            ->add('Estado', EnumType::class, [
                'class' => Status::class,
                'label' => 'Estado',
                'choice_label' => static fn (Status $status): string => $status->label(),
            ])
            ->add('Descripcion')
            ->add('Imagen')
            ->add('Creador', EntityType::class, [
                'class' => Usuario::class,
                'choice_label' => static fn (Usuario $usuario): string => (string) $usuario->getNombreYApellido(),
                'disabled' => true,
            ])
            ->add('Producto', EntityType::class, [
                'class' => Producto::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Beneficio::class,
        ]);
    }
}
