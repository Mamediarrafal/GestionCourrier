<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Contact;
use App\Entity\Courrier;
use App\Entity\Dossier;
use App\Entity\Priorite;
use App\Entity\Service;
use App\Entity\TypeCourrier;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CourrierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', TextType::class, [
                'label' => 'Référence',
                'required' => true,
            ])
            // ->add('objet', TextType::class, [
            //     'label' => 'Objet',
            //     'required' => true,
            // ])
            ->add('type', EntityType::class, [
                'class' => TypeCourrier::class,
                'choice_label' => 'nom',
                'label' => 'Type Courrier',
                'required' => true,
                'placeholder' => 'Sélectionnez un type de courrier',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('expediteur', EntityType::class, [
                'class' => Contact::class,
                'choice_label' => 'nom',
                'label' => 'Expéditeur',
                'required' => true,
                'placeholder' => 'Sélectionnez un expéditeur',
                'attr' => ['class' => 'form-control'],
            ])
            // ->add('destinataireUser', EntityType::class, [
            //     'class' => User::class,
            //     'choice_label' => 'nomComplet',
            //     'label' => 'Destinataire (Utilisateur)',
            //     'required' => false,
            //     'placeholder' => 'Sélectionnez un utilisateur',
            //     'attr' => ['class' => 'form-control'],
            // ])
            // ->add('destinataireService', EntityType::class, [
            //     'class' => Service::class,
            //     'choice_label' => 'nom',
            //     'label' => 'Destinataire (Service)',
            //     'required' => false,
            //     'placeholder' => 'Sélectionnez un service',
            //     'attr' => ['class' => 'form-control'],
            // ])
            // ->add('copie', EntityType::class, [
            //     'class' => User::class,
            //     'choice_label' => 'nomComplet',
            //     'label' => 'Copie',
            //     'multiple' => true,
            //     'required' => false,
            //     'attr' => ['class' => 'form-control'],
            // ])
            ->add('priorite', EntityType::class, [
                'class' => Priorite::class,
                'choice_label' => 'nom',
                'label' => 'Priorité',
                'required' => true,
                'placeholder' => 'Sélectionnez une priorité',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('date', DateType::class, [
                'label' => 'Date du courrier',
                'widget' => 'single_text',
                'required' => true,
                'attr' => ['class' => 'me-3'], // margin right for spacing
            ])
            ->add('dateArrivee', DateType::class, [
                'label' => 'Date d\'arrivée',
                'widget' => 'single_text',
                'required' => false,
                'attr' => ['class' => 'ms-3'], // margin left for spacing
            ])
            ->remove('statut')
            /*
            ->add('statut', ChoiceType::class, [
                'label' => 'Statut',
                'choices' => [
                    'Nouveau' => 'nouveau',
                    'Enregistré' => 'enregistre',
                    'Assigné' => 'assigne',
                    'En cours' => 'en_cours',
                    'En attente' => 'en_attente',
                    'Terminé' => 'termine',
                    'Réaffecté' => 'reaffecte',
                    'Archivé' => 'archive',
                ],
                'required' => true,
            ])
            */
            ->add('fichier', FileType::class, [
                'label' => 'Fichier',
                'required' => false,
                'mapped' => false,
            ])
            ->add('service', EntityType::class, [
                'class' => Service::class,
                'choice_label' => 'nom',
                'label' => 'Service',
                'required' => true,
                'placeholder' => 'Sélectionnez un service',
                'attr' => ['class' => 'form-control'],
            ])
            // ->add('dossier', TextType::class, [
            //     'label' => 'Dossier',
            //     'required' => false,
            //     'attr' => ['class' => 'autocomplete-dossier'],
            //     'mapped' => false,
            // ])
            // NOUVEAU : Champ caché pour l'utilisateur assigné automatiquement
            // ->add('assigneA', EntityType::class, [
            //     'class' => User::class,
            //     'choice_label' => 'nomComplet',
            //     'label' => 'Assigné à',
            //     'required' => false,
            //     'placeholder' => 'Sélectionnez un utilisateur',
            //     'attr' => ['class' => 'form-control'],
            // ])
            ->add('assignedUserId', HiddenType::class, [
                'mapped' => false,
                'required' => false,
                'attr' => ['id' => 'assigned_user_id']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Courrier::class,
        ]);
    }
}