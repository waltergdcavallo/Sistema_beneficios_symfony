<?php

namespace App\Form;

use App\Entity\DetalleVenta;
use App\Entity\Producto;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DetalleVentaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Id_producto', EntityType::class, [
                'class' => Producto::class,
                'choices' => $options['productos'],
                'label' => 'Producto',
                'choice_label' => static function (Producto $producto): string {
                    $precio = $producto->getPrecio();
                    return sprintf('%s ($%s)', $producto->getNombre(), number_format((float) $precio, 2, ',', '.'));
                },
                'placeholder' => 'Seleccioná un producto',
            ])
            ->add('Entregado', null, ['required' => false])
            ->add('Pagado', null, ['required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DetalleVenta::class,
            'productos' => [],
        ]);
    }
}
