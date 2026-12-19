<?php

namespace App\Form;

use App\Entity\Beneficio;
use App\Enum\Status;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\File;

class BeneficioType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $esEdicion = (bool) $options['es_edicion'];

        $builder
            ->add('Nombre', TextType::class)
            ->add('Fecha_inicio', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime',
            ])
            ->add('Fecha_fin', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime',
            ])
            ->add('Estado', EnumType::class, [
                'class' => Status::class,
                'label' => 'Estado',
                'choice_label' => static fn (Status $status): string => $status->label(),
            ])
            ->add('Descripcion', TextareaType::class)
            ->add('Imagen', FileType::class, [
                'label' => 'Imagen del beneficio',
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'campo-admin'],
                'constraints' => [
                    new Image(
                        maxSize: '2M',
                        mimeTypes: [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        mimeTypesMessage: 'Subí una imagen válida (JPG, PNG o WEBP).',
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Beneficio::class,
            'es_edicion' => false,
        ]);
    }
}
