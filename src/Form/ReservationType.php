<?php

namespace App\Form;

use App\Entity\Reservation;
use App\Entity\RestaurantTable;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

class ReservationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateTimeType::class, [ // CHANGÉ: de DateType à DateTimeType
                'label' => 'Date et heure de réservation',
                'widget' => 'single_text',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control datetimepicker',
                    'min' => (new \DateTime())->format('Y-m-d\TH:i')
                ],
                'required' => true,
                'empty_data' => null,
                'constraints' => [
                    new Assert\NotNull(message: 'La date est obligatoire.'),
                    new Assert\GreaterThan('now', message: 'La réservation doit être dans le futur.'),
                ],
            ])
            ->add('nbPersonnes', IntegerType::class, [
                'label' => 'Nombre de personnes',
                'attr' => [
                    'min' => 1,
                    'max' => 20,
                    'class' => 'form-control'
                ],
                'required' => true,
                'empty_data' => null,
                'constraints' => [
                    new Assert\NotNull(message: 'Le nombre de personnes est obligatoire.'),
                    new Assert\Range(min: 1, max: 20, notInRangeMessage: 'Choisissez entre {{ min }} et {{ max }} personnes.'),
                ],
            ])
            ->add('restaurantTable', EntityType::class, [
                'class' => RestaurantTable::class,
                'label' => 'Table',
                'choice_label' => function ($table) {
                    return 'Table ' . $table->getNumero() . ' - ' . $table->getCapacite() . ' pers';
                },
                'attr' => ['class' => 'form-control'],
                'required' => true,
                'constraints' => [new Assert\NotNull(message: 'Choisissez une table.')],
                'query_builder' => function ($repository) {
                    return $repository->createQueryBuilder('t')
                        ->where('t.status = :status')
                        ->setParameter('status', true);
                },
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Reservation::class,
            'constraints' => [
                new Assert\Callback(static function (Reservation $reservation, ExecutionContextInterface $context): void {
                    $table = $reservation->getRestaurantTable();
                    $guests = $reservation->getNbPersonnes();
                    if ($table !== null && $guests !== null && $guests > $table->getCapacite()) {
                        $context->buildViolation('Le nombre de personnes dépasse la capacité de la table.')
                            ->atPath('nbPersonnes')
                            ->addViolation();
                    }
                }),
            ],
        ]);
    }
}