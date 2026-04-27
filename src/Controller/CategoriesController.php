<?php

namespace App\Controller;

use App\Entity\Categories;
use App\Form\CategorieType;
use App\Repository\CategoriesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CategoriesController extends AbstractController
{
    #[Route('/categories', name: 'categories')]
    public function lister(CategoriesRepository $rep): Response
    {    $categories = $rep->findAll();
        return $this->render('categories/lister.html.twig', [
            'categories' => $categories,
        ]);
    }
    #[Route('/categories/add', name: 'categories_add')]
    public function add(Request $resquest,EntityManagerInterface $em): Response
    {    $cat=new Categories();
        $form=$this->createForm(CategorieType::class,$cat);
        $form->handleRequest($resquest); //lier l'objet form à l'objet request
        if ($form->isSubmitted()&& $form->isValid()) {

           try {
               $cat = $form->getData();
               //2persister et flush
               $em->persist($cat);
               $em->flush();
               $this->addFlash('success', "Insertion réussie");
               $this->addFlash('success', "un émail de confirmation vous a été envoyé");
               $this->addFlash('info', "veuillez passer à l'étape suivante");
               return $this->redirectToRoute('categories');
           }
           catch (\Exception $e){
               $this->addFlash('danger', $e->getMessage());
           }


        }

        return $this->render('categories/add.html.twig', ['f'=>$form]);
           }
}
