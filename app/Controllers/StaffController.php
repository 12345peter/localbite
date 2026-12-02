<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\Reservation;
use App\Models\Order;

class StaffController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireRole(['admin','reception','kitchen']);
        $this->view('staff/dashboard',['title'=>'Munkatársi vezérlőpult','user'=>Auth::user()]);
    }

    public function reservations(): void
    {
        Auth::requireRole(['admin','reception']);
        $this->view('staff/reservations',['title'=>'Foglalások','reservations'=>(new Reservation())->all(),'csrf'=>$this->csrf()]);
    }

    public function updateReservation(): void
    {
        Auth::requireRole(['admin','reception']);
        $this->post();
        try {
            (new Reservation())->updateStatus((int)($_POST['id'] ?? 0),(string)($_POST['status'] ?? ''));
            $this->flash('success','A foglalás státusza frissült.');
        } catch (\Throwable $e) { $this->flash('error',$e->getMessage()); }
        $this->redirect('reservations');
    }

    public function kitchen(): void
    {
        Auth::requireRole(['admin','kitchen']);
        $this->view('staff/kitchen',['title'=>'Konyhai rendelések','orders'=>(new Order())->all(),'csrf'=>$this->csrf()]);
    }

    public function updateOrder(): void
    {
        Auth::requireRole(['admin','kitchen']);
        $this->post();
        try {
            (new Order())->updateStatus((int)($_POST['id'] ?? 0),(string)($_POST['status'] ?? ''));
            $this->flash('success','A rendelés státusza frissült.');
        } catch (\Throwable $e) { $this->flash('error',$e->getMessage()); }
        $this->redirect('kitchen');
    }
}
