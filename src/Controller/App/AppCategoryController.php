<?php
namespace App\Controller\App; 

use App\Entity\Category; 
use App\Entity\Part; 
use App\Form\CategoryType; 
use App\Repository\CategoryRepository; 
use Doctrine\ORM\EntityManagerInterface; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; 
use Symfony\Component\HttpFoundation\Request; 
use Symfony\Component\HttpFoundation\Response; 
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app/stock/categories')] 
final class AppCategoryController extends AbstractController {
 #[Route('',name:'app_categories')] 
 public function index(CategoryRepository $r):Response{
    return $this->render('stock/category/index.html.twig',['categories'=>$r->findActive()]);
}
 #[Route('/new',name:'app_category_new',methods:['GET','POST'])] public function new(Request $r,EntityManagerInterface $em):Response{return $this->form(new Category(),$r,$em,false);}
 #[Route('/{id}/edit',name:'app_category_edit',methods:['GET','POST'])] public function edit(Category $c,Request $r,EntityManagerInterface $em):Response{return $this->form($c,$r,$em,true);}
 #[Route('/{id}/archive',name:'app_category_archive',methods:['POST'])] public function archive(Category $c,Request $r,EntityManagerInterface $em):Response{if(!$this->isCsrfTokenValid('archive-category-'.$c->getId(),(string)$r->request->get('_token')))throw $this->createAccessDeniedException();if($c->getParts()->exists(fn($k,Part $p)=>!$p->isArchived())){$this->addFlash('error','Archivez ou déplacez d’abord les pièces actives.');}else{$c->archive();$em->flush();}return $this->redirectToRoute('app_categories');}
 private function form(Category $c,Request $r,EntityManagerInterface $em,bool $edit):Response{$f=$this->createForm(CategoryType::class,$c);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){$em->persist($c);$em->flush();return $this->redirectToRoute('app_categories');}return $this->render('stock/category/form.html.twig',['form'=>$f,'category'=>$c,'editing'=>$edit]);}
}
