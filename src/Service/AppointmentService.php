<?php

namespace App\Service;

use App\Database;

class AppointmentService{
    private string $creator;
    private string $title;
    private ?string $description;
    private ?string $location;
    private string $option1;
    private ?string $option2;
    private ?string $option3;
    private int $duration_minutes;
    private int $duration_hours;
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function save(array $data): int{
        $this->creator = $data['creator'];
        $this->title = $data['title'];
        $this->description = $data['description'] ?? null;
        $this->location = $data['location'] ?? null;
        $this->option1 = $data['option1'];
        $this->option2 = $data['option2'] ?? null;
        $this->option3 = $data['option3'] ?? null;
        $this->duration_minutes = (int)$data['duration_minutes'] + ((int)$data['duration_hours']*60);

        $stmt = $this->db->prepare("
            INSERT INTO appointments (creator, title, description, location, option1, option2, option3, duration_minutes)
            VALUES (:creator, :title, :description, :location, :option1, :option2, :option3, :duration_minutes)
        ");
//        var_dump($this->option1);
//        var_dump($this->option2);
        $stmt->execute([
            'creator' => $this->creator,
            'title' =>$this->title,
            'description' => $this->description ?: null,
            'location' => $this->location ?: null,
            'option1' => $this->option1,
            'option2' => $this->option2 ?: null,
            'option3'=> $this->option3 ?: null,
            'duration_minutes' => $this->duration_minutes,
        ]);


        return (int)$this-> db->lastInsertId();
    }

    public function findById(int $id) :array{
        $stmt = $this->db->prepare("SELECT * FROM appointments WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $res = $stmt->fetch(\PDO::FETCH_ASSOC);
        return $res;
    }

}