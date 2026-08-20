<?php
namespace App\Controller\App;

use App\Enum\StockMovementType; 
use App\Form\StockMovementFormType; 
use App\Repository\InventoryRepository; 
use App\Repository\PartRepository; 
use App\Repository\StockMovementRepository; 
use App\Repository\WarehouseRepository; 
use App\Service\StockService; 
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController; 
use Symfony\Component\HttpFoundation\Request; 
use Symfony\Component\HttpFoundation\Response; 
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app/stock')] final class AppStockController extends AbstractController {
 #[Route('',name:'app_stock',methods:['GET'])] public function index(Request $r,PartRepository $p,InventoryRepository $i):Response{return $this->render('stock/index.html.twig',['parts'=>$p->findActiveWithSearch(trim($r->query->getString('search'))),'inventories'=>$i->findDetailed(),'search'=>$r->query->getString('search'),'stats'=>['parts'=>$p->count(['archivedAt'=>null]),'low'=>$p->countLowStock(),'out'=>$p->countOutOfStock(),'value'=>$p->totalValue()]]);}
 #[Route('/movement/new',name:'app_stock_movement_new',methods:['GET','POST'])] public function movement(Request $r,StockService $s):Response{$f=$this->createForm(StockMovementFormType::class,null,['method'=>'POST']);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){try{$d=$f->getData();$s->move($d['part'],$d['warehouse'],StockMovementType::from($d['type']),(float)$d['quantity'],$d['reason']??null,null,$d['destinationWarehouse']??null);$this->addFlash('success','Le mouvement de stock a été enregistré.');return $this->redirectToRoute('app_stock');}catch(\DomainException $e){$this->addFlash('error',$e->getMessage());}}return $this->render('stock/movement/form.html.twig',['form'=>$f]);}
 #[Route('/history',name:'app_stock_history',methods:['GET'])] public function history(Request $r,StockMovementRepository $m,PartRepository $p,WarehouseRepository $w):Response{$f=['part'=>$r->query->get('part'),'warehouse'=>$r->query->get('warehouse'),'type'=>$r->query->get('type'),'dateFrom'=>$r->query->get('dateFrom'),'dateTo'=>$r->query->get('dateTo')];return $this->render('stock/history.html.twig',['movements'=>$m->history($f),'filters'=>$f,'parts'=>$p->findActiveWithSearch(),'warehouses'=>$w->findActive(),'types'=>StockMovementType::cases()]);}
}
