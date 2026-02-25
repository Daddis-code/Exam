<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\Achat;
use App\Form\CommandeType;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/commande')]
class CommandeController extends AbstractController
{
    #[Route('/', name: 'app_commande_index', methods: ['GET'])]
    public function index(CommandeRepository $commandeRepository): Response
    {
        return $this->render('commande/index.html.twig', [
            'commandes' => $commandeRepository->findBy([], ['dateCommande' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'app_commande_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $commande = new Commande();
        // Ajouter au moins un achat par défaut
        $commande->addAchat(new Achat());

        $form = $this->createForm(CommandeType::class, $commande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Mettre à jour le prix unitaire de chaque achat
            foreach ($commande->getAchats() as $achat) {
                if ($achat->getProduit()) {
                    $achat->setPrixUnitaire($achat->getProduit()->getPrix());
                }
            }

            $entityManager->persist($commande);
            $entityManager->flush();

            $this->addFlash('success', 'Commande ' . $commande->getNumeroCommande() . ' créée avec succès !');
            return $this->redirectToRoute('app_commande_index');
        }

        return $this->render('commande/new.html.twig', [
            'commande' => $commande,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_commande_show', methods: ['GET'])]
    public function show(Commande $commande): Response
    {
        return $this->render('commande/show.html.twig', [
            'commande' => $commande,
        ]);
    }

    #[Route('/{id}/statut/{statut}', name: 'app_commande_statut', methods: ['POST'])]
    public function updateStatut(Commande $commande, string $statut, EntityManagerInterface $em): Response
    {
        $statutsValides = ['en_attente', 'confirmee', 'livree', 'annulee'];
        if (in_array($statut, $statutsValides)) {
            $commande->setStatut($statut);
            $em->flush();
            $this->addFlash('success', 'Statut mis à jour.');
        }
        return $this->redirectToRoute('app_commande_show', ['id' => $commande->getId()]);
    }
}
