<?php

namespace App\Controller;

use App\Entity\Categories;
use App\Entity\Livres;
use App\Form\AddLivreType;
use App\Form\CategorieType;
use App\Repository\LivresRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/admin', name: 'admin_')]
final class LivresController extends AbstractController
{
    #[Route('/livres', name: 'livres')]
    public function index(): Response
    {
        return $this->render('livres/index.html.twig', [
            'controller_name' => 'LivresController',
        ]);
    }
    #[Route('/livres/lister', name: 'livres_lister')]
    public function lister(LivresRepository $rep,PaginatorInterface $paginator, Request $request): Response
    {
        $pagination = $paginator->paginate(
            $rep->findAll(), /* query NOT result */
            $request->query->getInt('page', 1), /* page number */
            10 /* limit per page */
        );

        //dd($livres);
          return $this->render('livres/lister.html.twig', [
            'livres' => $pagination,
        ]);
    }
    //paramConverter
    #[Route('/livres/show/{id}', name: 'livres_show')]
    public function show(Livres $livre): Response
    {
        return $this->render('livres/show.html.twig', [
            'livre' => $livre,
        ]);
    }
    #[Route('/livres/add', name: 'livres_add')]
    public function add(Request $resquest,EntityManagerInterface $em): Response
    {    $livre=new Livres();
        $form=$this->createForm(AddLivreType::class, $livre);
        $form->handleRequest($resquest); //lier l'objet form à l'objet request
        if ($form->isSubmitted()&& $form->isValid()) {

            try {
                $cat = $form->getData();
                //2persister et flush
                $em->persist($livre);
                $em->flush();
                $this->addFlash('success', "Insertion réussie");

                return $this->redirectToRoute('livres_lister');
            }
            catch (\Exception $e){
                $this->addFlash('danger', $e->getMessage());
            }


        }

        return $this->render('Livres/add.html.twig', ['f'=>$form]);
    }
    #[Route('/livres/delete/{id}', name: 'livres_delete')]
    public function delete(EntityManagerInterface $em,Livres $livre): Response
    {
        $em->remove($livre);
        $em->flush();
        return $this->redirectToRoute('livres_lister');
    }
    #[Route('/livres/update/{id}', name: 'livres_update')]
    public function update(EntityManagerInterface $em, Livres $livre): Response
    {
        $livre->setPrix($livre->getPrix()+10);
        $em->flush();
        return $this->redirectToRoute('livres_lister');
    }
}
