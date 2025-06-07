CREATE TABLE appointments (
      id SERIAL PRIMARY KEY,
      creator VARCHAR(255) NOT NULL,
      title VARCHAR(255) NOT NULL,
      description TEXT,
      location VARCHAR(255),
      option1 TIMESTAMP NOT NULL,
      option2 TIMESTAMP,
      option3 TIMESTAMP,
      duration_minutes INTEGER NOT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE replies (
     id SERIAL PRIMARY KEY,
     appointment_id INT NOT NULL,
     responder_name VARCHAR(255) NOT NULL,
     selected_option VARCHAR(255) NOT NULL,
     FOREIGN KEY (appointment_id) REFERENCES appointments(id)
);