<?php

require_once __DIR__ . '/vendor/autoload.php';



use CloudComputing\AppointCord\Controller\AppointmentController;

$controller = new AppointmentController();

//echo "<p>container id: " . gethostname() . "</p>";
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    if (isset($_POST['responder_name'])){
        $controller->processReply();
    }else{
        $controller->createAppointment();
    }
}elseif (isset($_GET['id'], $_GET['reply'])){
    $appointmentId = (int)$_GET['id'];
    $controller->showReplies($appointmentId);
}elseif (isset($_GET['id'])) {
    $appointmentId = (int)$_GET['id'];
    $controller->showResults($appointmentId);
}else{
    $controller->showForm();
}
