<?php

namespace App\Form;

use App\Entity\Courrier;
use App\Entity\DocumentJoint;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DocumentJointType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du document',
                'required' => true,
            ])
            ->add('chemin', FileType::class, [
                'label' => 'Fichier',
                'required' => true,
                'mapped' => false,
            ])
            ->add('courrier', EntityType::class, [
                'class' => Courrier::class,
                'choice_label' => 'reference',
                'label' => 'Courrier associé',
                'required' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => DocumentJoint::class,
        ]);
    }
}
