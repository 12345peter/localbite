<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Menu;
use App\Models\Reservation;
use DateTime;

class ReservationController extends Controller
{
    public function create(): void
    {
        $this->view('reservation/create',[
            'title'=>'Asztalfoglalás és előrendelés',
            'tables'=>(new Reservation())->tables(),
            'menu'=>(new Menu())->active(),
            'csrf'=>$this->csrf()
        ]);
    }

    public function store(): void
    {
        $this->post();
        $name=trim($_POST['guest_name'] ?? '');
        $email=filter_var(trim($_POST['guest_email'] ?? ''),FILTER_VALIDATE_EMAIL);
        $phone=trim($_POST['guest_phone'] ?? '');
        $date=trim($_POST['reservation_date'] ?? '');
        $time=trim($_POST['start_time'] ?? '');
        $party=(int)($_POST['party_size'] ?? 0);
        $table=(int)($_POST['table_id'] ?? 0);
        $note=trim($_POST['note'] ?? '');

        $dateObj=DateTime::createFromFormat('Y-m-d',$date);
        if (!$name || !$email || !$phone || !$dateObj || $dateObj->format('Y-m-d')!==$date ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/',$time) || $party<1 || $party>20 || $table<1) {
            $this->flash('error','Ellenőrizd a kötelező mezőket és a megadott adatokat.');
            $this->redirect('reservation');
        }
        if ($date < date('Y-m-d')) {
            $this->flash('error','Múltbeli dátumra nem lehet foglalást leadni.');
            $this->redirect('reservation');
        }
        $appConfig = require dirname(__DIR__, 2) . '/config/config.php';
        $opening = $appConfig['app']['opening_time'] ?? '10:00';
        $closing = $appConfig['app']['closing_time'] ?? '22:00';
        if ($time < $opening || $time >= $closing) {
            $this->flash('error', "Foglalás csak $opening és $closing között adható le.");
            $this->redirect('reservation');
        }

        $ids=$_POST['menu'] ?? [];
        if (!is_array($ids)) $ids=[];
        $quantities=$_POST['quantity'] ?? [];
        $menuRows=(new Menu())->findMany($ids);
        $items=[];
        foreach ($menuRows as $row) {
            $qty=max(1,min(20,(int)($quantities[$row['id']] ?? 1)));
            $items[]=['id'=>(int)$row['id'],'quantity'=>$qty,'price'=>(int)$row['price']];
        }

        try {
            $code=(new Reservation())->create([
                'guest_name'=>$name,'guest_email'=>$email,'guest_phone'=>$phone,
                'reservation_date'=>$date,'start_time'=>$time,'party_size'=>$party,
                'table_id'=>$table,'note'=>$note
            ],$items,(int)($appConfig['app']['reservation_duration_minutes'] ?? 120));
            $_SESSION['reservation_code']=$code;
            $this->redirect('reservation/success');
        } catch (\Throwable $e) {
            $this->flash('error',$e->getMessage());
            $this->redirect('reservation');
        }
    }

    public function success(): void
    {
        $code=$_SESSION['reservation_code'] ?? null;
        unset($_SESSION['reservation_code']);
        if (!$code) $this->redirect('');
        $this->view('reservation/success',['title'=>'Foglalás elküldve','code'=>$code]);
    }
}
