<?php

class database {

    private $host;
    private $user;
    private $pass;
    private $pdo;
    private $db_name;
    private $db_prefix;

    public function __construct() {
        $this->host = 'localhost';
        $this->user = 'root';
        $this->pass = 'root';
        $this->db_name = 'zacpress';
        $this->db_prefix = 'zac_';

        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host}", 
                $this->user, 
                $this->pass
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Check if the database exists and create it if not
            $this->pdo->exec("CREATE DATABASE IF NOT EXISTS {$this->db_name} CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

            // Now connect to the newly created database
            $this->pdo->exec("USE {$this->db_name}");

            try {
                $this->addUserTable();
            }
            catch (Exception $e) {
                echo "Error creating users table: " . $e->getMessage();
            }

            try {
                $this->addPostTable();
            }
            catch (Exception $e) {
                echo "Error creating posts table: " . $e->getMessage();
            }

        } catch (PDOException $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    /*

    Columns array structure:
    [
        ['name' => 'column_name', 'type' => 'column_type', 'extra' => 'extra_info'],
        ['name' => 'column_name', 'type' => 'column_type', 'extra' => 'extra_info']
    ]

    // Example usage:

    $columns = [
        ['name' => 'id', 'type' => 'INT', 'extra' => 'AUTO_INCREMENT PRIMARY KEY'],
        ['name' => 'username', 'type' => 'VARCHAR(50)', 'extra' => 'NOT NULL']
    ];

    // Notes:
    The extra field is used to specify additional SQL constraints or properties for a column, such as NOT NULL, UNIQUE, DEFAULT, or AUTO_INCREMENT

    */
    public function createTable($table_name, $columns=[], $includeTimestamps=true) {

        try {

            if (empty($columns)) {
                throw new Exception("Columns array cannot be empty.");
            }

            $sql = "CREATE TABLE IF NOT EXISTS `{$this->db_prefix}{$table_name}` ("; // Start the query

            foreach ( $columns as $column ) {
                if (!isset($column['name'], $column['type'])) {
                    throw new Exception("Each column must have at least 'name' and 'type' keys.");
                }

                $sql .= "`{$column['name']}` {$column['type']}";

                // Add extra properties if provided (e.g., NOT NULL, UNIQUE)
                if (!empty($column['extra'])) {
                    $sql .= " {$column['extra']}";
                }

                $sql .= ",";
            }

            if ($includeTimestamps) {
                $sql .= "`created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
            } else {
                $sql = rtrim($sql, ','); // Remove trailing comma
            }

            $sql .= ");"; // End the query

            return $this->pdo->exec($sql);
        }
        catch (Exception $e) {
            echo "Error creating table: " . $e->getMessage();
            return false;
        }

    }

    public function dropTable($table_name) {
        try {
            return $this->pdo->exec("DROP TABLE IF EXISTS `{$this->db_prefix}{$table_name}`");
        } catch (PDOException $e) {
            echo "Error dropping table: " . $e->getMessage();
            return false;
        }
    }

    public function dropAllTables() {
        try {
            // Fetch all table names in the current database
            $tables = $this->pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    
            if (empty($tables)) {
                echo "No tables found to drop.";
                return;
            }
    
            // Drop each table
            foreach ($tables as $table) {
                $this->pdo->exec("DROP TABLE IF EXISTS `{$table}`");
                echo "Table '{$table}' dropped successfully.<br>";
            }
        } catch (PDOException $e) {
            // Handle exceptions
            echo "Error dropping tables: " . $e->getMessage();
        }
    }

    public function addColumn($table_name, $column_name, $column_type, $extra = '') {
        try {
            // Construct the SQL query
            $sql = "ALTER TABLE `{$table_name}` ADD `{$column_name}` {$column_type}";
            if (!empty($extra)) {
                $sql .= " {$extra}";
            }
    
            // Execute the query
            $result = $this->pdo->exec($sql);
            echo "Column '{$column_name}' added successfully to table '{$table_name}'.";
            return $result;
        } catch (PDOException $e) {
            // Handle exceptions
            echo "Error adding column '{$column_name}' to table '{$table_name}': " . $e->getMessage();
            return false;
        }
    }

    public function dropColumn($table_name, $column_name) {
        try {
            // Construct the SQL query
            $sql = "ALTER TABLE `{$table_name}` DROP COLUMN `{$column_name}`";
    
            // Execute the query
            $result = $this->pdo->exec($sql);
            echo "Column '{$column_name}' dropped successfully from table '{$table_name}'.";
            return $result;
        } catch (PDOException $e) {
            // Handle exceptions
            echo "Error dropping column '{$column_name}' from table '{$table_name}': " . $e->getMessage();
            return false;
        }
    }

    public function testDatabaseConnection() {
        try {
            // Check if the database exists
            $dbExists = $this->pdo->query("SHOW DATABASES LIKE '{$this->db_name}'")->fetch();
            if ($dbExists) {
                echo "Database '{$this->db_name}' exists.<br>";
            } else {
                echo "Database '{$this->db_name}' does not exist.<br>";
                return;
            }
    
            // Use the database
            $this->pdo->exec("USE {$this->db_name}");
    
            // Fetch all tables
            $tables = $this->pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            if (!empty($tables)) {
                echo "Tables in '{$this->db_name}':<br>";
                foreach ($tables as $table) {
                    echo "Table: {$table}<br>";
                    
                    // Fetch columns for the table
                    $columns = $this->pdo->query("SHOW COLUMNS FROM {$table}")->fetchAll(PDO::FETCH_ASSOC);
                    echo "Columns:<br>";
                    foreach ($columns as $column) {
                        echo "- {$column['Field']} ({$column['Type']})";
                        if (!empty($column['Key'])) {
                            echo " [{$column['Key']}]";
                        }
                        if (!empty($column['Default'])) {
                            echo " DEFAULT '{$column['Default']}'";
                        }
                        if ($column['Null'] === 'NO') {
                            echo " NOT NULL";
                        }
                        echo "<br>";
                    }
                    echo "<br>";
                }
            } else {
                echo "No tables found in '{$this->db_name}'.<br>";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function addUserTable() {
        $this->createTable('users', [
            ['name' => 'id', 'type' => 'INT', 'extra' => 'AUTO_INCREMENT PRIMARY KEY'],
            ['name' => 'username', 'type' => 'VARCHAR(50)', 'extra' => 'NOT NULL'],
            ['name' => 'password', 'type' => 'VARCHAR(255)', 'extra' => 'NOT NULL']
        ]);
    }

    public function addPostTable() {
        $this->createTable('posts', [
            ['name' => 'id', 'type' => 'INT', 'extra' => 'AUTO_INCREMENT PRIMARY KEY'],
            ['name' => 'post_type', 'type' => 'TEXT', 'extra' => 'NOT NULL'],
            ['name' => 'permalink', 'type' => 'VARCHAR(255)', 'extra' => 'NOT NULL'],
            ['name' => 'title', 'type' => 'VARCHAR(255)', 'extra' => 'NOT NULL'],
            ['name' => 'content', 'type' => 'TEXT', 'extra' => 'NOT NULL']
        ]);
    }

    public function addUser($username, $password) {
        $sql = "INSERT INTO `{$this->db_prefix}users` (username, password) VALUES (:username, :password)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['username' => $username, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function addPost($post_type, $title, $content, $permalink) {
        $sql = "INSERT INTO `{$this->db_prefix}posts` (post_type, title, content, permalink) VALUES (:post_type, :title, :content, :permalink)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['post_type' => $post_type, 'title' => $title, 'content' => $content, 'permalink' => $permalink]);
    }

    public function retrievePost($permalink) {
        try {
            if (empty($permalink)) {
                throw new InvalidArgumentException("Permalink cannot be empty.");
            }
    
            $sql = "SELECT * FROM `{$this->db_prefix}posts` WHERE permalink = :permalink AND post_type = 'post'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['permalink' => $permalink]);
            
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
            return $post ?: null; // Return null if no result
        } catch (PDOException $e) {
            error_log("Error retrieving post: " . $e->getMessage());
            return false;
        } catch (InvalidArgumentException $e) {
            error_log("Invalid input: " . $e->getMessage());
            return false;
        }
    }

    public function retrievePage($permalink) {
        try {
            if (empty($permalink)) {
                throw new InvalidArgumentException("Permalink cannot be empty.");
            }
    
            $sql = "SELECT * FROM `{$this->db_prefix}posts` WHERE permalink = :permalink AND post_type = 'page'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['permalink' => $permalink]);
            
            $post = $stmt->fetch(PDO::FETCH_ASSOC);
            return $post ?: null; // Return null if no result
        } catch (PDOException $e) {
            error_log("Error retrieving post: " . $e->getMessage());
            return false;
        } catch (InvalidArgumentException $e) {
            error_log("Invalid input: " . $e->getMessage());
            return false;
        }
    }
    
    public function retrieveAllPages() {
        $sql = "SELECT * FROM `{$this->db_prefix}posts` WHERE post_type = 'page'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function retrieveAllPosts() {
        $sql = "SELECT * FROM `{$this->db_prefix}posts` WHERE post_type = 'post'";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function retrieveAllUsers() {
        try {
            $sql = "SELECT * FROM `{$this->db_prefix}users`";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error retrieving users: " . $e->getMessage();
            return false;
        }
    }
    
    
}
