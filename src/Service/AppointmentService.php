<?php

namespace CloudComputing\AppointCord\Service;

use CloudComputing\AppointCord\Database;
use CloudComputing\AppointCord\Entity\Appointment;


class AppointmentService
{
    private $db;

    public function __construct(){
        $this->db = Database::getInstance()->getConnection();
    }
    public function save(Appointment $appointment): int{
        $total_min = $appointment ->getDurationMinutes() + ($appointment->getDurationHours() *60);

        $stmt = $this->db->prepare("
            INSERT INTO appointments (creator, title, description, location, option1, option2, option3, duration_minutes)
            VALUES (:creator, :title, :description, :location, :option1, :option2, :option3, :duration_minutes)
        ");

        $stmt->execute([
            'creator' => $appointment->getCreator(),
            'title' => $appointment->getTitle(),
            'description' => $appointment->getDescription() ?:null,
            'location' => $appointment->getLocation() ?:null,
            'option1' => $appointment->getOption1(),
            'option2' => $appointment->getOption2() ?:null,
            'option3' => $appointment->getOption3() ?:null,
            'duration_minutes' => $total_min,
        ]);
//        echo var_dump($stmt);

        return (int)$this->db->lastInsertId();
    }
    public function getAppointmentById(int $id): ?Appointment{
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();
        if ($data){
            $appointment = new Appointment(
                $data['creator'],
                $data['title'],
                $data['description'],
                $data['location'],
                $data['option1'],
                $data['option2'],
                $data['option3'],
                $data['duration_minutes'] % 60,
                intdiv($data['duration_minutes'], 60)
            );
            return $appointment;
        }
        return null;
    }
    public function saveReply( int $appointmentId, string $responderName, string $selectedOption){
        $stmt = $this->db->prepare("INSERT INTO replies (appointment_id, responder_name, selected_option) 
                                        VALUES (:appointment_id, :responder_name, :selected_option)");
        $stmt->execute([
            'appointment_id' => $appointmentId,
            'responder_name' => $responderName,
            'selected_option' => $selectedOption,
        ]);
    }
}
