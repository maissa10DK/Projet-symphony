<?php
namespace App\Controller;

use App\Entity\Panier;
use App\Entity\Produits;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PanierController extends AbstractController
{
    #[Route('/panier', name: 'panier_index')]
    public function index(ManagerRegistry $doctrine): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $items = $doctrine->getRepository(Panier::class)->findBy(['user' => $user]);

        return $this->render('panier/index.html.twig', [
            'items' => $items,
        ]);
    }

    #[Route('/panier/ajouter', name: 'panier_ajouter', methods:['POST'])]
    public function ajouter(Request $request, ManagerRegistry $doctrine): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $produitId = $request->request->get('p_id');
        $quantite  = (int) $request->request->get('quantite', 1);

        $produit = $doctrine->getRepository(Produits::class)->find($produitId);
        if (!$produit) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $em = $doctrine->getManager();
        $panierRepo = $doctrine->getRepository(Panier::class);

        $item = $panierRepo->findOneBy(['user' => $user, 'produit' => $produit]);
        if ($item) {
            $item->setQuantite($item->getQuantite() + $quantite);
        } else {
            $item = new Panier();
            $item->setUser($user)
                ->setProduit($produit)
                ->setQuantite($quantite);
            $em->persist($item);
        }

        $em->flush();
        return $this->redirectToRoute('panier_index');
    }

    #[Route('/panier/supprimer/{id}', name: 'panier_supprimer')]
    public function supprimer(Panier $item, ManagerRegistry $doctrine): Response
    {
        $em = $doctrine->getManager();
        $em->remove($item);
        $em->flush();

        return $this->redirectToRoute('panier_index');
    }
}
