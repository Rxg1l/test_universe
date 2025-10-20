<?php
class CosmicObject {
    private $db;
    private $table = 'cosmic_objects';

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $conn = $this->db->getConnection();
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
        $result = $conn->query($query);
        
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getById($id) {
    try {
        echo "<!-- DEBUG getById: Starting search for ID: " . $id . " -->";
        
        $conn = $this->db->getConnection();
        echo "<!-- DEBUG getById: Got connection -->";
        
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        echo "<!-- DEBUG getById: Query: " . $query . " -->";
        
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            echo "<!-- DEBUG getById: Prepare failed: " . $conn->error . " -->";
            return null;
        }
        echo "<!-- DEBUG getById: Prepare successful -->";
        
        $stmt->bind_param("s", $id);
        echo "<!-- DEBUG getById: Bound parameter: " . $id . " -->";
        
        $stmt->execute();
        echo "<!-- DEBUG getById: Execute successful -->";
        
        $result = $stmt->get_result();
        echo "<!-- DEBUG getById: Rows found: " . $result->num_rows . " -->";
        
        if ($result->num_rows === 0) {
            echo "<!-- DEBUG getById: No data found -->";
            return null;
        }
        
        $data = $result->fetch_assoc();
        echo "<!-- DEBUG getById: Data found - ID: " . $data['id'] . ", Title: " . $data['title'] . " -->";
        
        $stmt->close();
        return $data;
        
    } catch (Exception $e) {
        echo "<!-- DEBUG getById: Exception: " . $e->getMessage() . " -->";
        return null;
    }
}

public function getByTitle($title) {
    try {
        $conn = $this->db->getConnection();
        
        // Clean the search term
        $search_term = trim($title);
        
        // 1. First try exact match
        $query = "SELECT * FROM " . $this->table . " WHERE title = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $search_term);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        // 2. Try case-insensitive exact match
        $query = "SELECT * FROM " . $this->table . " WHERE LOWER(title) = LOWER(?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $search_term);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        // 3. Try partial matching (LIKE)
        $query = "SELECT * FROM " . $this->table . " WHERE title LIKE ?";
        $stmt = $conn->prepare($query);
        $like_term = "%" . $search_term . "%";
        $stmt->bind_param("s", $like_term);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        
        return null;
        
    } catch (Exception $e) {
        error_log("getByTitle error: " . $e->getMessage());
        return null;
    }
}

    public function update($id, $title, $type, $description, $image) {
    try {
        $conn = $this->db->getConnection();
        $query = "UPDATE " . $this->table . " SET title = ?, type = ?, description = ?, image = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("sssss", $title, $type, $description, $image, $id);
        return $stmt->execute();
        
    } catch (Exception $e) {
        error_log("Update error: " . $e->getMessage());
        return false;
    }
}

    public function delete($id) {
        $conn = $this->db->getConnection();
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            return false;
        }
        
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // classes/CosmicObject.php
public function create($id, $type, $title, $description, $image = 'default.jpg') {
    $sql = "INSERT INTO cosmic_objects (id, type, title, description, image) VALUES (?, ?, ?, ?, ?)";
    
    try {
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param("sssss", $id, $type, $title, $description, $image);
        return $stmt->execute();
    } catch (Exception $e) {
        error_log("Error creating cosmic object: " . $e->getMessage());
        return false;
    }
}
}
?>