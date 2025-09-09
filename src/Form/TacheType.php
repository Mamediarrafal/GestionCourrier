<?php

namespace App\Form;

use App\Entity\Courrier;
use App\Entity\Tache;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TacheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
            ])
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'En cours' => 'en_cours',
                    'En attente' => 'en_attente',
                    'Terminée' => 'terminee',
                    'Annulée' => 'annulee',
                ],
                'required' => true,
            ])
            ->add('assigneA', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'nomComplet',
                'label' => 'Assigné à',
                'required' => true,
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
            'data_class' => Tache::class,
        ]);
    }
}
