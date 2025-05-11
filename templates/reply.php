<?php if (!isset($appointment)): ?>
    <h2>Appointment Not Found</h2>
<?php endif;?>

<div class="reply-container">
    <h2>Reply to Appointment</h2>
    <form method="POST" action="index.php">
        <input type="hidden" name="appointment_id" value="<?=$appointmentId?>">
        <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" name="responder_name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Select an option:</label>
            <div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="selected_option" id="option1"
                           value="<?= $appointment->getOption1()?>" required>
                    <label class="form-check-label" for="option1">
                        <?=$appointment->getOption1() ?>
                    </label>
                </div>
                <?php if ($appointment->getOption2()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="selected_option" id="option2"
                               value="<?=$appointment->getOption2()?>">
                        <label class="form-check-label" for="option2">
                            <?=$appointment->getOption2() ?>
                        </label>
                    </div>
                <?php endif; ?>
                <?php if ($appointment->getOption3()): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="selected_option" id="option3"
                               value="<?=$appointment->getOption3()?>">
                        <label class="form-check-label" for="option3">
                            <?= $appointment->getOption3() ?>
                        </label>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="button-cont">
            <button type="submit" class="btn btn-primary">Submit Response</button>
        </div>
    </form>
</div>