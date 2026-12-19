<?php

namespace App\Form;

use App\Entity\Venta;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateType;

class VentaType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Fecha_venta', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Fecha de venta',
                'input' => 'datetime',
            ])
            ->add('Monto')
            ->add('Cantidad', IntegerType::class, [
                'required' => false,
                'empty_data' => '1',
                'attr' => ['min' => 1, 'value' => 1],
            ])
            ->add('Detalle', CollectionType::class, [
                'entry_type' => DetalleVentaType::class,
                'entry_options' => [
                    'productos' => $options['productos'],
                ],
                'by_reference' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Venta::class,
            'productos' => [],
        ]);
    }
}
