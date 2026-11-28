<?php

namespace App\Form;

use App\Entity\DetalleVenta;
use App\Entity\Producto;
use App\Entity\Venta;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DetalleVentaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Entregado', CheckboxType::class, [
                'label' => 'Si',
                'label' => 'No',
            ])
            ->add('Pagado', CheckboxType::class, [
                'label' => 'Si',
                'label' => 'No',
            ])
            ->add('Id_venta', EntityType::class, [
                'class' => Venta::class,
                'choice_label' => 'id',
            ])
            ->add('Id_producto', EntityType::class, [
                'class' => Producto::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DetalleVenta::class,
        ]);
    }
}
