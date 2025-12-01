<?php

namespace App\Controller;

use App\Entity\Produits;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProduitDetailController extends AbstractController
{
    #[Route('/produits/{id}', name: 'produit_detail')]
    public function detail(int $id, ManagerRegistry $doctrine): Response
    {
        $produit = $doctrine->getRepository(Produits::class)->find($id);

        if (!$produit) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        return $this->render('produits/detail.html.twig', [
            'produit' => $produit
        ]);
    }
}
