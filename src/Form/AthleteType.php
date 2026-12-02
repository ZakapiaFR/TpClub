<?php

namespace App\Form;

use App\Entity\Athlete;
use App\Entity\Profil;
use App\Entity\Sport;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AthleteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
        ->add('nom', TextType::class, ['label' => 'Nom'])
        ->add('prenom', TextType::class, ['label' => 'Prénom', 'required' => false])
        ->add('dtn', DateType::class, ['label' => 'Date de naissance', 'widget' => 'single_text', 'required' => false])
        ->add('sexe', ChoiceType::class, ['label' => 'Sexe', 'choices' => ['Masculin' => 'M', 'Féminin' => 'F'], 'required' => false])
        ->add('email', EmailType::class, ['label' => 'Email', 'required' => false])
        ->add('tph', TextType::class, ['label' => 'Téléphone', 'required' => false])
        ->add('nationalite', TextType::class, ['label' => 'Nationalité', 'required' => false])
        ->add('profil', EntityType::class, ['class' => Profil::class, 'choice_label' => 'description', 'label' => 'Profil', 'required' => false])
        ->add('sport', EntityType::class, ['class' => Sport::class, 'choice_label' => 'nom', 'label' => 'Sports pratiqués', 'multiple' => true, 'expanded' => true, 'required' => false]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Athlete::class,
        ]);
    }
}
