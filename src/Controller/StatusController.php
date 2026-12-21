<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class StatusController extends AbstractController
{
    #[Route('/status/health', name: 'app_health', methods: ['GET'])]
    public function health(EntityManagerInterface $em): JsonResponse
    {
        try {
            $em->getConnection()->fetchOne('SELECT 1');
            $status = 'healthy';
            $statusCode = Response::HTTP_OK;
        } catch (\Exception $e) {
            $status = 'unhealthy';
            $statusCode = Response::HTTP_SERVICE_UNAVAILABLE;
        }
        
        return $this->json([
            'status' => $status,
            'timestamp' => (new \DateTime())->format('c'),
            'version' => '1.0.0'
        ], $statusCode, ['Cache-Control' => 'no-store']);
    }
}