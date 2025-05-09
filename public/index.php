<?php

require_once __DIR__ . '/../vendor/autoload.php';


use CloudComputing\AppointCord\Controller\AppointmentController;

$controller = new AppointmentController();


if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $controller->createAppointment();
}elseif (isset($_GET['id'])){
    $appointmentId = $_GET['id'];
    $controller->showResults($appointmentId);
}else{
    $controller->showForm();
}
