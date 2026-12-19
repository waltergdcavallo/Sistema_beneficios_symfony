<?php

namespace App\Form;

use App\Entity\Beneficio;
use App\Entity\Producto;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var string|null $creador */
        $creador = $options['creador'];

        $builder
            ->add('Nombre')
            ->add('Precio')
            ->add('Stock_inicial')
            ->add('Stock_actual')
            ->add('Id_beneficio', EntityType::class, [
                'class' => Beneficio::class,
                'choice_label' => 'Nombre',
                'choices' => $options['beneficios'],
                'placeholder' => $options['beneficios'] === []
                    ? 'No tenés beneficios libres, creá uno primero'
                    : 'Seleccioná un beneficio',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Producto::class,
            'creador' => null,
            'beneficios' => null,
        ]);
    }
}
