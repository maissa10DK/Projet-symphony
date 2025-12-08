<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\CommandeProduit;
use App\Entity\Panier;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommandeController extends AbstractController
{
    #[Route('/commande/passer', name: 'commande_pass', methods: ['POST'])]
    public function passer(ManagerRegistry $doctrine): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $em = $doctrine->getManager();
        $panierRepo = $doctrine->getRepository(Panier::class);
        $panierItems = $panierRepo->findBy(['user' => $user]);

        if (!$panierItems) {
            $this->addFlash('error', 'Votre panier est vide.');
            return $this->redirectToRoute('panier_index');
        }

        $total = 0;
        foreach ($panierItems as $item) {
            $total += $item->getProduit()->getPrix() * $item->getQuantite();
        }
        $total += 7; // frais de livraison

        // Création de la commande
        $commande = new Commande();
        $commande->setUser($user)
            ->setTotal($total)
            ->setStatus('En attente')
            ->setDateCommande(new \DateTime());
        $em->persist($commande);

        // Ajouter les produits dans commande_produit
        foreach ($panierItems as $item) {
            $cp = new CommandeProduit();
            $cp->setCommande($commande)
                ->setProduit($item->getProduit())
                ->setQuantite($item->getQuantite());
            $em->persist($cp);
            $em->remove($item); // vider le panier
        }

        $em->flush();

        $this->addFlash('success', 'Votre commande a été passée avec succès !');

        return $this->redirectToRoute('commande_confirmation'); // page de confirmation
    }

    #[Route('/commande/confirmation', name: 'commande_confirmation')]
    public function confirmation(): Response
    {
        return $this->render('commande/confirmation.html.twig');
    }
}
