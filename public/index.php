<?php

    require_once __DIR__ . '/../src/autoload.php';
    //checking db connection
    //require_once __DIR__ . '/../src/Database.php';
    //
    //use App\Database;
    //
    //try {
    //    $db = Database::getInstance()->getConnection();
    //    echo "Database is connectedd!";
    //} catch (Exception $e) {
    //    echo "Connection is failed: ";
    //}
    use App\Service\AppointmentService;



    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $appointment = new AppointmentService();
        $appointmentId = $appointment->save($_POST);
        header('Location: results.php?id=' . $appointmentId);
        exit();
    }

    include_once __DIR__ . '/../templates/header.php';
    include_once __DIR__ . '/../templates/app_form.php';
    include_once __DIR__ . '/../templates/footer.php';
?>

