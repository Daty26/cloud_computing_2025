<div class="container mt-5">
    <h2>Appointment Details</h2>
    <div class="container mt-5">
        <p><strong>Creator:</strong> <?= htmlspecialchars($appointment->getCreator()) ?></p>
        <p><strong>Title:</strong> <?= htmlspecialchars($appointment->getTitle()) ?></p>
        <p><strong>Description:</strong> <?= htmlspecialchars($appointment->getDescription() ?? 'N/A') ?></p>
        <p><strong>Location:</strong> <?= htmlspecialchars($appointment->getLocation() ?? 'N/A') ?></p>
        <p><strong>Option 1:</strong> <?= htmlspecialchars($appointment->getOption1()) ?></p>
        <p><strong>Option 2:</strong> <?= htmlspecialchars($appointment->getOption2() ?? 'N/A') ?></p>
        <p><strong>Option 3:</strong> <?= htmlspecialchars($appointment->getOption3() ?? 'N/A') ?></p>
        <p><strong>Duration (minutes):</strong> <?= htmlspecialchars($appointment->getDurationMinutes()) ?></p>
        <p><strong>Duration (hours):</strong> <?= htmlspecialchars($appointment->getDurationHours()) ?></p>
    </div>
</div>