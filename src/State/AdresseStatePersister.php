<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Adresse;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\HttpException;

class AdresseStatePersister implements ProcessorInterface
{
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        private Security $security,
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if ($data instanceof Adresse && ('POST' === $operation->getMethod() || 'PATCH' === $operation->getMethod())) {
            $user = $this->security->getUser();

            if (!$user) {
                throw new \LogicException('Utilisateur non authentifié.');
            }

            $data->setUser($user);

            if ($this->isDuplicateAdresse($data)) {
                throw new HttpException(422, 'Cette adresse existe déjà pour cet utilisateur.');
            }
        }

        try {
            return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
        } catch (UniqueConstraintViolationException $e) {
            throw new HttpException(422, 'Cette adresse existe déjà pour cet utilisateur.');
        }
    }

    private function isDuplicateAdresse(Adresse $adresse): bool
    {
        $existingAdresse = $this->entityManager->getRepository(Adresse::class)->findOneBy([
            'user' => $adresse->getUser(),
            'adresse' => $adresse->getAdresse(),
            'zipcode' => $adresse->getZipcode(),
            'city' => $adresse->getCity(),
        ]);

        return null !== $existingAdresse && $existingAdresse->getId() !== $adresse->getId();
    }
}
