<?php
namespace CloudComputing\AppointCord\Controller;

use CloudComputing\AppointCord\Service\AppointmentService;
use CloudComputing\AppointCord\Entity\Appointment;

class AppointmentController{

    private AppointmentService $service;

    public function __construct(){
        $this->service = new AppointmentService();
    }
    public function showForm(){
        require_once __DIR__ . '/../../templates/header.php';
        require_once __DIR__ . '/../../templates/app_form.php';
        require_once __DIR__ . '/../../templates/footer.php';
    }

    public function createAppointment(){
        if(!isset($_POST['creator'], $_POST['title'], $_POST['option1'])){
            die('Required fields missing');
        }
        $appointment = new Appointment(
            $_POST['creator'],
            $_POST['title'],
            $_POST['description'] ?? null,
            $_POST['location'] ?? null,
            $_POST['option1'],
            $_POST['option2'] ?? null,
            $_POST['option3'] ?? null,
            (int)$_POST['duration_minutes'],
            (int)$_POST['duration_hours']
        );

        $appointmentId = $this->service->save($appointment);
        header('Location: index.php?id=' . $appointmentId);
        exit();


    }
    public function showResults(int $appointmentId){

        $appointment = $this->service->getAppointmentById($appointmentId);

        if (!$appointment) {
            die('Appointment not found!');
        }


        // Render results
        require_once __DIR__ . '/../../templates/header.php';
        require_once __DIR__ . '/../../templates/results.php';
        require_once __DIR__ . '/../../templates/footer.php';
    }
}
