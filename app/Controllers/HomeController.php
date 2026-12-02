<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Menu;
use App\Models\Reservation;

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'title'=>'LocalBite – Helyi ízek, egyszerű foglalás',
            'menu'=>(new Menu())->active(),
            'tables'=>(new Reservation())->tables(),
        ]);
    }
}
