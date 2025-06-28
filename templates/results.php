<?php
    if (!isset($appointment)) {
        echo '<div class="container mt-5"><h2>Appointment Not Found</h2>';
        echo '<p>The requested appointment could not be found. Please try again later.</p></div>';
        require_once __DIR__ . '/../templates/footer.php';
        exit();
    }

    use CloudComputing\AppointCord\Database;

    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("select responder_name, selected_option from replies where appointment_id = :id");
    $stmt->execute(['id' => $appointmentId]);
    $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $options = [
        $appointment->getOption1() => [],
    ];
    if ($appointment->getOption2()) $options[$appointment->getOption2()] = [];
    if ($appointment->getOption3()) $options[$appointment->getOption3()] = [];

    foreach ($replies as $reply) {
        $option = $reply['selected_option'];
        if (isset($options[$option])) {
            $options[$option][] = $reply['responder_name'];
        }
    }
?>

<div class="results-container">
    <h2 class="mt-5">Appointment Details</h2>
    <table class="appointment-table mt-4">
        <tr><th>Title</th><td><?=$appointment->getTitle()?></td></tr>
        <tr><th>Creator</th><td><?=$appointment->getCreator()?></td></tr>
        <tr><th>Description</th><td><?= nl2br($appointment->getDescription() ?? '———') ?></td></tr>
        <tr><th>Location</th><td><?= $appointment->getLocation() ?? '———'?></td></tr>
        <tr><th>Option 1</th><td><?= $appointment->getOption1() ?></td></tr>
        <tr><th>Option 2</th><td><?= $appointment->getOption2() ?? '———'?></td></tr>
        <tr><th>Option 3</th><td><?= $appointment->getOption3() ?? '———'?></td></tr>
        <tr>
            <th>Duration</th>
            <td><?= $appointment->getDurationHours()?> hours,
                <?=$appointment->getDurationMinutes()?> minutes</td>
        </tr>
    </table>
    <h3>Vote Summary</h3>
    <table class="appointment-table">
        <thead>
        <tr>
            <th>Option</th>
            <th>Votes</th>
            <th>Responders</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($options as $option => $voters): ?>
            <tr>
                <td><?= $option?></td>
                <td><?= count($voters) ?></td>
                <td><?= $voters ? implode(', ', $voters) : '———' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="text-center mt-4">
        <a class="btn btn-primary" href="index.php">Create new</a>
        <a class="btn btn-primary" href="index.php?id=<?=$appointmentId?>&reply=true">Vote</a>
    </div>
</div>
