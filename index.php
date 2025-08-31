<?php

class Database {

    private $connection;

    public function __construct($host, $dbname, $username, $password = "") {
        try {
            $this->connection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            echo "Connected successfully"; 
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    public function getConnection() {
        return $this->connection;
    }
}

class Todo {
    private $db;
    public function __construct(Database $database) {
        $this->db = $database->getConnection();
    }

    public function createTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS todos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT
        )");
    }

    public function getAllTodos() {
        $stmt = $this->db->query("SELECT * FROM todos");
        return $stmt->fetchAll();
    }

    public function getTodoById($id) {
        $stmt = $this->db->prepare("SELECT * FROM todos WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function addTodo($title, $description) {
        $stmt = $this->db->prepare("INSERT INTO todos (title, description) VALUES (:title, :description)");
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    public function updateTodo($id, $title, $description) {
        $stmt = $this->db->prepare("UPDATE todos SET title = :title, description = :description WHERE id = :id");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    public function deleteTodo($id) {
        $stmt = $this->db->prepare("DELETE FROM todos WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}

$database = new Database("localhost", "pdo_todos", "root");

$todo = new Todo($database);

// $todo->createTable();

// $todo->addTodo("Sample Task 1", "This is a sample task description.");
// $todo->addTodo("Sample Task 2", "This is a sample task description.");
// $todo->addTodo("Sample Task 3", "This is a sample task description.");

$todos = $todo->getAllTodos();

// $todo = $todo->getTodoById(2);

// $todo->updateTodo(2, "Updated Task 2", "This is an updated task description.");

// $todo->deleteTodo(2);

echo "<pre>";
var_dump($todos);
echo "</pre>";


