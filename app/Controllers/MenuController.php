<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['admin']);
        $this->view('admin/menu',['title'=>'Menükezelés','menu'=>(new Menu())->all(),'csrf'=>$this->csrf()]);
    }

    public function create(): void
    {
        Auth::requireRole(['admin']);
        $this->post();
        $name=trim($_POST['name'] ?? '');
        $description=trim($_POST['description'] ?? '');
        $price=(int)($_POST['price'] ?? 0);
        if ($name==='' || $price<0) {
            $this->flash('error','Adj meg érvényes nevet és árat.');
            $this->redirect('admin/menu');
        }
        (new Menu())->create($name,$description,$price);
        $this->flash('success','A menüelem létrejött.');
        $this->redirect('admin/menu');
    }

    public function toggle(): void
    {
        Auth::requireRole(['admin']);
        $this->post();
        (new Menu())->toggle((int)($_POST['id'] ?? 0));
        $this->flash('success','A menüelem állapota módosult.');
        $this->redirect('admin/menu');
    }
}
