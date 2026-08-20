<?php
namespace App\Controller\App;
use App\Entity\PurchaseOrder;
use App\Entity\Supplier;
use App\Form\PurchaseOrderType;
use App\Form\SupplierType;
use App\Repository\PurchaseOrderRepository;
use App\Repository\SupplierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/suppliers')]
final class AppSupplierController extends AbstractController
{
    #[Route('',name:'app_suppliers',methods:['GET'])]
    public function index(Request $r,SupplierRepository $s,PurchaseOrderRepository $p):Response{$q=trim($r->query->getString('search'));return $this->render('supplier/index.html.twig',['suppliers'=>$s->findActiveWithCounters($q),'orders'=>$p->findActive($q),'search'=>$q]);}
    #[Route('/new',name:'app_supplier_new',methods:['GET','POST'])]
    public function new(Request $r,EntityManagerInterface $em):Response{$s=new Supplier();$f=$this->createForm(SupplierType::class,$s);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){$em->persist($s);$em->flush();$this->addFlash('success','Fournisseur ajouté.');return $this->redirectToRoute('app_suppliers');}return $this->render('supplier/new.html.twig',['supplier'=>$s,'supplierForm'=>$f]);}
    #[Route('/{id}/edit',name:'app_supplier_edit',requirements:['id'=>'\\d+'],methods:['GET','POST'])]
    public function edit(Supplier $s,Request $r,EntityManagerInterface $em):Response{if(!$s->isActive())throw $this->createNotFoundException();$f=$this->createForm(SupplierType::class,$s);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){$em->flush();$this->addFlash('success','Fournisseur mis à jour.');return $this->redirectToRoute('app_suppliers');}return $this->render('supplier/edit.html.twig',['supplier'=>$s,'supplierForm'=>$f]);}
    #[Route('/archives',name:'app_supplier_archives',methods:['GET'])]
    public function archives(SupplierRepository $s,PurchaseOrderRepository $p):Response{return $this->render('supplier/archives.html.twig',['suppliers'=>$s->findArchived(),'orders'=>$p->findArchived()]);}
    #[Route('/{id}/archive',name:'app_supplier_archive',requirements:['id'=>'\\d+'],methods:['POST'])]
    public function archive(Supplier $s,Request $r,EntityManagerInterface $em):Response{if(!$this->isCsrfTokenValid('archive-supplier-'.$s->getId(),$r->request->getString('_token')))throw $this->createAccessDeniedException();$s->setActive(false);$em->flush();$this->addFlash('success','Fournisseur archivé.');return $this->redirectToRoute('app_suppliers');}
    #[Route('/{id}/restore',name:'app_supplier_restore',requirements:['id'=>'\\d+'],methods:['POST'])]
    public function restore(Supplier $s,Request $r,EntityManagerInterface $em):Response{if(!$this->isCsrfTokenValid('restore-supplier-'.$s->getId(),$r->request->getString('_token')))throw $this->createAccessDeniedException();$s->setActive(true);$em->flush();return $this->redirectToRoute('app_supplier_archives');}
    #[Route('/orders/new',name:'app_purchase_new',methods:['GET','POST'])]
    public function newOrder(Request $r,EntityManagerInterface $em):Response{$p=new PurchaseOrder();$f=$this->createForm(PurchaseOrderType::class,$p);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){$em->persist($p);$em->flush();$this->addFlash('success','Achat enregistré.');return $this->redirectToRoute('app_suppliers');}return $this->render('supplier/order_new.html.twig',['order'=>$p,'orderForm'=>$f]);}
    #[Route('/orders/{id}/edit',name:'app_purchase_edit',requirements:['id'=>'\\d+'],methods:['GET','POST'])]
    public function editOrder(PurchaseOrder $p,Request $r,EntityManagerInterface $em):Response{if($p->isArchived())throw $this->createNotFoundException();$f=$this->createForm(PurchaseOrderType::class,$p);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){$em->flush();$this->addFlash('success','Achat mis à jour.');return $this->redirectToRoute('app_suppliers');}return $this->render('supplier/order_edit.html.twig',['order'=>$p,'orderForm'=>$f]);}
    #[Route('/orders/{id}/archive',name:'app_purchase_archive',requirements:['id'=>'\\d+'],methods:['POST'])]
    public function archiveOrder(PurchaseOrder $p,Request $r,EntityManagerInterface $em):Response{if(!$this->isCsrfTokenValid('archive-purchase-'.$p->getId(),$r->request->getString('_token')))throw $this->createAccessDeniedException();$p->archive();$em->flush();return $this->redirectToRoute('app_suppliers');}
    #[Route('/orders/{id}/restore',name:'app_purchase_restore',requirements:['id'=>'\\d+'],methods:['POST'])]
    public function restoreOrder(PurchaseOrder $p,Request $r,EntityManagerInterface $em):Response{if(!$this->isCsrfTokenValid('restore-purchase-'.$p->getId(),$r->request->getString('_token')))throw $this->createAccessDeniedException();$p->restore();$em->flush();return $this->redirectToRoute('app_supplier_archives');}
}
