<?php

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface as FormFormBuilderInterface;
use Symfony\Component\Form\Test\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserNewType extends AbstractType
{
    public function buildForm(FormFormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('roles', ChoiceType::class, [
                'choices' => [
                    'Administrateur' => 'ROLE_ADMIN',
                    'Employé' => 'ROLE_USER',
                ],
                'multiple' => true,
                'expanded' => false,
                'label' => 'Rôle(s)'
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Prénom'
            ])
            ->add('lastname', TextType::class, [
                'label' => 'Nom'
            ])
            ->add('telephon', TextType::class, [
                'label' => 'N° de téléphone'
            ])
            ->add('address', TextType::class, [
                'label' => 'Adresse'
            ])
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class, // ✅ changé ici
                'first_options' => [
                    'label' => 'Mot de passe',
                    'help' => 'Le mot de passe doit comporter au moins 15 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.'
                ],
                'second_options' => [
                    'label' => 'Confirmation du mot de passe',
                ],
                'required' => $options['require_password'],
                'invalid_message' => 'Les mots de passe ne correspondent pas.',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Enregistrer'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'require_password' => false,
        ]);

        $resolver->setAllowedTypes('require_password', 'bool');
    }
}
