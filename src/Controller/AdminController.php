<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\FormationRepository;
use App\Repository\PlaylistRepository;
use App\Repository\CategorieRepository;
use App\Entity\Formation;
use App\Entity\Playlist;
use App\Entity\Categorie;
use App\Form\FormationType;
use App\Form\PlaylistType;
use App\Form\CategorieType;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin_index')]
    public function index(): Response
    {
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

    #[Route('/admin/formations/new', name: 'admin_formations_new')]
    public function newFormation(Request $request, EntityManagerInterface $em): Response
    {
        $formation = new Formation();
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($formation);
            $em->flush();

            return $this->redirectToRoute('admin_formations');
        }

        return $this->render('admin/formations_form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Nouvelle formation',
        ]);
    }

    #[Route('/admin/formations/{id}/edit', name: 'admin_formations_edit')]
    public function editFormation(Formation $formation, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(FormationType::class, $formation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('admin_formations');
        }

        return $this->render('admin/formations_form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Modifier la formation',
        ]);
    }

    /**
     * Supprime Formation (très simplifié)
     */
    #[Route('/admin/formations/{id}/delete', name: 'admin_formations_delete', methods: ['POST'])]
    public function supprFormation(Formation $formation, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_formation_'.$formation->getId(), $request->request->get('_token'))) {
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

    #[Route('/admin/playlists/new', name: 'admin_playlists_new')]
    public function newPlaylist(Request $request, EntityManagerInterface $em): Response
    {
        $playlist = new Playlist();
        $form = $this->createForm(PlaylistType::class, $playlist);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($playlist);
            $em->flush();

            return $this->redirectToRoute('admin_playlists');
        }

        return $this->render('admin/playlists_form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Nouvelle playlist',
        ]);
    }

    #[Route('/admin/playlists/{id}/edit', name: 'admin_playlists_edit')]
    public function editPlaylist(Playlist $playlist, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PlaylistType::class, $playlist);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('admin_playlists');
        }

        return $this->render('admin/playlists_form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Modifier la playlist',
        ]);
    }

    #[Route('/admin/playlists/{id}/delete', name: 'admin_playlists_delete', methods: ['POST'])]
    public function deletePlaylist(Playlist $playlist, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_playlist_'.$playlist->getId(), $request->request->get('_token'))) {
            $em->remove($playlist);
            $em->flush();
        }

        return $this->redirectToRoute('admin_playlists');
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

    #[Route('/admin/categories/new', name: 'admin_categories_new')]
    public function newCategorie(Request $request, EntityManagerInterface $em): Response
    {
        $categorie = new Categorie();
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($categorie);
            $em->flush();

            return $this->redirectToRoute('admin_categories');
        }

        return $this->render('admin/categories_form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Nouvelle catégorie',
        ]);
    }

    #[Route('/admin/categories/{id}/edit', name: 'admin_categories_edit')]
    public function editCategorie(Categorie $categorie, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CategorieType::class, $categorie);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('admin_categories');
        }

        return $this->render('admin/categories_form.html.twig', [
            'form' => $form->createView(),
            'title' => 'Modifier la catégorie',
        ]);
    }

    #[Route('/admin/categories/{id}/delete', name: 'admin_categories_delete', methods: ['POST'])]
    public function deleteCategorie(Categorie $categorie, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete_categorie_'.$categorie->getId(), $request->request->get('_token'))) {
            $em->remove($categorie);
            $em->flush();
        }

        return $this->redirectToRoute('admin_categories');
    }
}
