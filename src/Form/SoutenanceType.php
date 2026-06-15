<?php

namespace App\Form;

use App\Entity\Enseignant;
use App\Entity\Etudiant;
use App\Entity\Salle;
use App\Entity\Soutenance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SoutenanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date',
            ])
            ->add('heure', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Heure',
            ])
            ->add('description', TextareaType::class, [
                'required' => false,
                'label' => 'Description',
            ])
            ->add('etudiant', EntityType::class, [
                'class' => Etudiant::class,
                'choice_label' => fn(Etudiant $e) => $e->getPrenom() . ' ' . $e->getNom(),
                'label' => 'Étudiant',
                'placeholder' => '-- Sélectionner --',
            ])
            ->add('president', EntityType::class, [
                'class' => Enseignant::class,
                'choice_label' => fn(Enseignant $e) => $e->getPrenom() . ' ' . $e->getNom(),
                'label' => 'Président du jury',
                'placeholder' => '-- Sélectionner --',
            ])
            ->add('rapporteur', EntityType::class, [
                'class' => Enseignant::class,
                'choice_label' => fn(Enseignant $e) => $e->getPrenom() . ' ' . $e->getNom(),
                'label' => 'Rapporteur',
                'placeholder' => '-- Sélectionner --',
            ])
            ->add('examinateur', EntityType::class, [
                'class' => Enseignant::class,
                'choice_label' => fn(Enseignant $e) => $e->getPrenom() . ' ' . $e->getNom(),
                'label' => 'Examinateur',
                'placeholder' => '-- Sélectionner --',
            ])
            ->add('salle', EntityType::class, [
                'class' => Salle::class,
                'choice_label' => fn(Salle $s) => $s->getCode() . ' - ' . $s->getLocalisation(),
                'label' => 'Salle',
                'placeholder' => '-- Sélectionner --',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Soutenance::class,
        ]);
    }
}
