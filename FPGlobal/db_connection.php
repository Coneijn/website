    <?php
    // db_connection.php
    // Archivo para la conexión a la base de datos MySQL

    // Define las constantes de conexión a la base de datos
    define('DB_HOST', 'localhost'); // O la IP/nombre de host de tu servidor de base de datos
    define('DB_NAME', 'alexisa4_evento_boletos'); // El nombre de la base de datos que creamos
    define('DB_USER', 'alexisa4_root'); // Tu nombre de usuario de la base de datos
    define('DB_PASS', 'O3$in@+wWUq3'); // Tu contraseña de la base de datos

    /**
     * Establece y devuelve la conexión PDO a la base de datos.
     * @return PDO La instancia de conexión PDO.
     * @throws PDOException Si la conexión falla.
     */
    function getDbConnection() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en errores
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve filas como arrays asociativos
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Deshabilita la emulación de prepared statements
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            return $pdo;
        } catch (PDOException $e) {
            error_log("Error de conexión a la base de datos: " . $e->getMessage());
            die("Error de conexión a la base de datos. Por favor, inténtalo de nuevo más tarde.");
        }
    }
    ?>

