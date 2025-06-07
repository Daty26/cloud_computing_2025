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
        //already checks on frontend side (just in case)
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
//        echo json_encode($appointment);
        $appointmentId = $this->service->save($appointment);
        header('Location: index.php?id=' . $appointmentId);
        exit();


    }
    public function showResults(int $appointmentId){

        $appointment = $this->service->getAppointmentById($appointmentId);

        require_once __DIR__ . '/../../templates/header.php';
        if (!$appointment) {
            die('<h3>Appointment not found!</h3>');
        }

        require_once __DIR__ . '/../../templates/results.php';
        require_once __DIR__ . '/../../templates/footer.php';
    }
    public function showReplies(int $appointmentId){
        $appointment = $this->service->getAppointmentById($appointmentId);

        require_once __DIR__ . '/../../templates/header.php';
        if (!$appointment) {
            die('<h3>Appointment not found!</h3>');
        }

        require_once __DIR__ . '/../../templates/reply.php';
        require_once __DIR__ . '/../../templates/footer.php';

    }
    public function processReply(){
        //already checks on frontend side (just in case)
        if (!isset($_POST['appointment_id'], $_POST['responder_name'], $_POST['selected_option'])){
            die('Invalid input');
        }

        $appointmentId = (int)$_POST['appointment_id'];
        $responderName = $_POST['responder_name'];
        $selectedOption = $_POST['selected_option'];

        $this->service->saveReply($appointmentId, $responderName, $selectedOption);

        header("Location: index.php?id=$appointmentId");
        exit();
    }

}
