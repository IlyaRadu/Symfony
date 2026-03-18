<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\FormationRepository;
use App\Repository\PlaylistRepository;
use App\Repository\CategorieRepository;
use App\Entity\Formation;
use App\Entity\Playlist;
use App\Entity\Categorie;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_index')]
    public function index(): Response
    {
        $isAdmin = true; 
        if(!$isAdmin) {
            return $this->redirectToRoute('formations');
        }

        return $this->render('admin/index.html.twig', [
            'titre' => 'Back-Office Administration',
        ]);
    }

    /**
     * Liste Formations
     */
    #[Route('/admin/formations', name: 'admin_formations')]
    public function adminFormations(FormationRepository $formationRepo): Response
    {
        $formations = $formationRepo->findAll();
        return $this->render('admin/formations.html.twig', [
            'formations' => $formations,
        ]);
    }

    /**
     * Supprime Formation (très simplifié)
     */
    #[Route('/admin/formation/suppr/{id}', name: 'admin_formation_suppr')]
    public function supprFormation($id, FormationRepository $formationRepo): Response
    {
        $formation = $formationRepo->find($id);
        if($formation) {
            $em = $this->getDoctrine()->getManager();
            $em->remove($formation);
            $em->flush();
        }
        return $this->redirectToRoute('admin_formations');
    }

    /**
     * Liste Playlists
     */
    #[Route('/admin/playlists', name: 'admin_playlists')]
    public function adminPlaylists(PlaylistRepository $playlistRepo): Response
    {
        $playlists = $playlistRepo->findAll();
        return $this->render('admin/playlists.html.twig', [
            'playlists' => $playlists,
        ]);
    }

    /**
     * Liste Categories
     */
    #[Route('/admin/categories', name: 'admin_categories')]
    public function adminCategories(CategorieRepository $categorieRepo): Response
    {
        $categories = $categorieRepo->findAll();
        return $this->render('admin/categories.html.twig', [
            'categories' => $categories,
        ]);
    }
}
