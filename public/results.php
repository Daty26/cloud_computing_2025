<?php

    require_once __DIR__ . '/../src/Database.php';
    require_once __DIR__ . '/../src/Service/AppointmentService.php';

    use App\Service\AppointmentService;


    $appointmentId = $_GET['id'] ?? null;

    if (!$appointmentId) {
        echo "appointmentId is incorrect";
        exit;
    }
    $appointmentService = new AppointmentService();
    $appointment = $appointmentService->findById($appointmentId);

    if (!$appointment) {
        echo "appointment is not found";
        exit;
    }
    require_once __DIR__ . '/../templates/header.php';
?>

<div class="container mt-5">
    <h2>Appointment Details</h2>
    <?= $appointment["title"] ?>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
