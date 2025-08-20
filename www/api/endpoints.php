
<?php
/**
 * API Endpoints para Reino de Habbo
 * Compatible con XAMPP MySQL
 */

// Headers de seguridad y CORS
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Configurar zona horaria
date_default_timezone_set('America/Mexico_City');

// Incluir archivos necesarios
require_once __DIR__ . '/../config/database.php';

// Función para manejar errores de manera segura
function handleError($message, $code = 500) {
    http_response_code($code);
    echo json_encode([
        'error' => true,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit();
}

// Función para respuesta exitosa
function handleSuccess($data, $message = 'Success') {
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
}

// Initialize database connection with error handling
try {
    $database = new Database(__DIR__ . '/../config/config.php');
    $db = $database->getConnection();

    // Verificar conexión
    if (!$database->testConnection()) {
        handleError('No se puede conectar a la base de datos', 503);
    }

} catch (Exception $e) {
    handleError('Error de configuración de base de datos: ' . $e->getMessage(), 503);
}

// Get request method and endpoint parameter
$request_method = $_SERVER['REQUEST_METHOD'];

// Get action from POST data or GET parameter
$action = '';
$input = [];

if ($request_method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: [];
    $action = $input['action'] ?? '';
}

if (empty($action) && isset($_GET['action'])) {
    $action = $_GET['action'];
}

// Get endpoint from URL parameter or query string for backwards compatibility
$endpoint = '';
if (isset($_GET['endpoint'])) {
    $endpoint = '/' . ltrim($_GET['endpoint'], '/');
} else {
    // Para compatibilidad directa sin mod_rewrite
    $request_uri = $_SERVER['REQUEST_URI'];
    $path = parse_url($request_uri, PHP_URL_PATH);
    $endpoint = str_replace('/api/endpoints.php', '', $path);
    if (empty($endpoint)) {
        $endpoint = isset($_GET['action']) ? '/' . $_GET['action'] : '/';
    }
}

// Route handling basado en action parameter para XAMPP
if (!empty($action)) {
    switch ($action) {
        case 'update_content':
            if ($request_method === 'POST') {
                try {
                    $data = $input['data'] ?? [];
                    
                    // Validate required fields
                    $requiredFields = ['main_title', 'main_description', 'feature_1', 'feature_2', 'feature_3', 'footer_text'];
                    foreach ($requiredFields as $field) {
                        if (empty($data[$field])) {
                            handleError("Campo requerido: $field", 400);
                        }
                    }

                    // Check if content table exists, create if not
                    $createTable = "CREATE TABLE IF NOT EXISTS site_content (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        content_key VARCHAR(50) UNIQUE NOT NULL,
                        content_value TEXT NOT NULL,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    )";
                    $db->exec($createTable);

                    // Update or insert content
                    $stmt = $db->prepare("INSERT INTO site_content (content_key, content_value) VALUES (?, ?) 
                                         ON DUPLICATE KEY UPDATE content_value = VALUES(content_value)");
                    
                    foreach ($data as $key => $value) {
                        $stmt->execute([$key, $value]);
                    }

                    handleSuccess([], 'Contenido actualizado exitosamente');
                } catch (Exception $e) {
                    handleError('Error al actualizar contenido: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'get_content':
            if ($request_method === 'GET' || $request_method === 'POST') {
                try {
                    $stmt = $db->prepare("SELECT content_key, content_value FROM site_content");
                    $stmt->execute();
                    $content = $stmt->fetchAll();
                    
                    $result = [];
                    foreach ($content as $item) {
                        $result[$item['content_key']] = $item['content_value'];
                    }
                    
                    handleSuccess($result);
                } catch (Exception $e) {
                    handleError('Error al obtener contenido: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'get_users':
            if ($request_method === 'GET' || $request_method === 'POST') {
                try {
                    // Create user_timers table if it doesn't exist
                    $createTimersTable = "CREATE TABLE IF NOT EXISTS user_timers (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        user_id INT NOT NULL,
                        started_by VARCHAR(255) NOT NULL DEFAULT '',
                        total_time INT DEFAULT 0,
                        is_running BOOLEAN DEFAULT FALSE,
                        is_paused BOOLEAN DEFAULT FALSE,
                        start_time TIMESTAMP NULL,
                        last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
                    )";
                    $db->exec($createTimersTable);

                    // Get all users (both verified and unverified for admin purposes)
                    $stmt = $db->prepare("
                        SELECT id, habbo_username, role, is_verified
                        FROM users 
                        ORDER BY habbo_username
                    ");
                    $stmt->execute();
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Debug: log the number of users found
                    error_log("Users found: " . count($users));
                    
                    handleSuccess($users);
                } catch (Exception $e) {
                    error_log("Error in get_users: " . $e->getMessage());
                    handleError('Error al obtener usuarios: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'get_timers':
            if ($request_method === 'GET' || $request_method === 'POST') {
                try {
                    $stmt = $db->prepare("
                        SELECT user_id, started_by, total_time, is_running, is_paused, start_time
                        FROM user_timers
                    ");
                    $stmt->execute();
                    $timers = $stmt->fetchAll();
                    
                    handleSuccess($timers);
                } catch (Exception $e) {
                    handleError('Error al obtener timers: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'start_timer':
            if ($request_method === 'POST') {
                try {
                    session_start();
                    $user_id = $input['user_id'] ?? null;
                    $operator_name = $_SESSION['username'] ?? 'Sistema';

                    if (!$user_id) {
                        handleError('ID de usuario requerido', 400);
                    }

                    // Check if timer already exists
                    $stmt = $db->prepare("SELECT * FROM user_timers WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $existing = $stmt->fetch();

                    if ($existing) {
                        // Update existing timer
                        $stmt = $db->prepare("
                            UPDATE user_timers 
                            SET is_running = TRUE, is_paused = FALSE, started_by = ?, start_time = NOW()
                            WHERE user_id = ?
                        ");
                        $stmt->execute([$operator_name, $user_id]);
                        $total_time = $existing['total_time'];
                    } else {
                        // Create new timer
                        $stmt = $db->prepare("
                            INSERT INTO user_timers (user_id, started_by, is_running, start_time) 
                            VALUES (?, ?, TRUE, NOW())
                        ");
                        $stmt->execute([$user_id, $operator_name]);
                        $total_time = 0;
                    }

                    handleSuccess([
                        'total_time' => $total_time,
                        'started_by' => $operator_name
                    ]);
                } catch (Exception $e) {
                    handleError('Error al iniciar timer: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'pause_timer':
            if ($request_method === 'POST') {
                try {
                    $user_id = $input['user_id'] ?? null;

                    if (!$user_id) {
                        handleError('ID de usuario requerido', 400);
                    }

                    // Update total time and pause - only if timer is running and not paused
                    $stmt = $db->prepare("
                        UPDATE user_timers 
                        SET total_time = total_time + CASE 
                            WHEN start_time IS NOT NULL THEN TIMESTAMPDIFF(SECOND, start_time, NOW())
                            ELSE 0
                        END,
                        is_paused = TRUE, 
                        start_time = NULL
                        WHERE user_id = ? AND is_running = TRUE AND is_paused = FALSE
                    ");
                    $stmt->execute([$user_id]);

                    // Get updated total time to confirm
                    $stmt = $db->prepare("SELECT total_time FROM user_timers WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $result = $stmt->fetch();

                    handleSuccess([
                        'total_time' => $result['total_time'] ?? 0
                    ]);
                } catch (Exception $e) {
                    handleError('Error al pausar timer: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'resume_timer':
            if ($request_method === 'POST') {
                try {
                    $user_id = $input['user_id'] ?? null;

                    if (!$user_id) {
                        handleError('ID de usuario requerido', 400);
                    }

                    $stmt = $db->prepare("
                        UPDATE user_timers 
                        SET is_paused = FALSE, start_time = NOW()
                        WHERE user_id = ? AND is_running = TRUE AND is_paused = TRUE
                    ");
                    $stmt->execute([$user_id]);

                    handleSuccess([]);
                } catch (Exception $e) {
                    handleError('Error al reanudar timer: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'stop_timer':
            if ($request_method === 'POST') {
                try {
                    $user_id = $input['user_id'] ?? null;

                    if (!$user_id) {
                        handleError('ID de usuario requerido', 400);
                    }

                    // Update total time and stop
                    $stmt = $db->prepare("
                        UPDATE user_timers 
                        SET total_time = CASE 
                            WHEN is_paused = FALSE THEN total_time + TIMESTAMPDIFF(SECOND, start_time, NOW())
                            ELSE total_time
                        END,
                        is_running = FALSE, is_paused = FALSE, start_time = NULL
                        WHERE user_id = ?
                    ");
                    $stmt->execute([$user_id]);

                    // Get final total time
                    $stmt = $db->prepare("SELECT total_time FROM user_timers WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $result = $stmt->fetch();

                    handleSuccess([
                        'total_time' => $result['total_time'] ?? 0
                    ]);
                } catch (Exception $e) {
                    handleError('Error al detener timer: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'cancel_timer':
            if ($request_method === 'POST') {
                try {
                    $user_id = $input['user_id'] ?? null;

                    if (!$user_id) {
                        handleError('ID de usuario requerido', 400);
                    }

                    $stmt = $db->prepare("DELETE FROM user_timers WHERE user_id = ?");
                    $stmt->execute([$user_id]);

                    handleSuccess([]);
                } catch (Exception $e) {
                    handleError('Error al cancelar timer: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'get_timer_config':
            if ($request_method === 'GET' || $request_method === 'POST') {
                try {
                    // Ensure timer_config table exists and has default data
                    $createTable = "CREATE TABLE IF NOT EXISTS timer_config (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        max_time_seconds INT DEFAULT 0,
                        auto_reset_enabled BOOLEAN DEFAULT FALSE,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    )";
                    $db->exec($createTable);

                    // Insert default config if none exists
                    $db->exec("INSERT IGNORE INTO timer_config (id, max_time_seconds, auto_reset_enabled) VALUES (1, 0, FALSE)");

                    $stmt = $db->prepare("SELECT * FROM timer_config WHERE id = 1");
                    $stmt->execute();
                    $config = $stmt->fetch();

                    // Get active users count
                    $stmt = $db->prepare("SELECT COUNT(*) as count FROM user_timers WHERE is_running = TRUE");
                    $stmt->execute();
                    $activeCount = $stmt->fetch()['count'];

                    // Get completed today count
                    $stmt = $db->prepare("SELECT COUNT(*) as count FROM timer_history WHERE DATE(completion_date) = CURDATE()");
                    $stmt->execute();
                    $completedToday = $stmt->fetch()['count'];

                    handleSuccess([
                        'config' => $config,
                        'active_users' => $activeCount,
                        'completed_today' => $completedToday
                    ]);
                } catch (Exception $e) {
                    handleError('Error al obtener configuración: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'update_timer_config':
            if ($request_method === 'POST') {
                try {
                    $max_time_seconds = intval($input['max_time_seconds'] ?? 0);
                    $auto_reset_enabled = $input['auto_reset_enabled'] ?? false;

                    if ($max_time_seconds < 0) {
                        handleError('El tiempo máximo no puede ser negativo', 400);
                    }

                    // Ensure timer_config table exists
                    $createTable = "CREATE TABLE IF NOT EXISTS timer_config (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        max_time_seconds INT DEFAULT 0,
                        auto_reset_enabled BOOLEAN DEFAULT FALSE,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    )";
                    $db->exec($createTable);

                    $stmt = $db->prepare("
                        INSERT INTO timer_config (id, max_time_seconds, auto_reset_enabled) 
                        VALUES (1, ?, ?) 
                        ON DUPLICATE KEY UPDATE 
                        max_time_seconds = VALUES(max_time_seconds),
                        auto_reset_enabled = VALUES(auto_reset_enabled)
                    ");
                    $stmt->execute([$max_time_seconds, $auto_reset_enabled ? 1 : 0]);

                    handleSuccess([
                        'max_time_seconds' => $max_time_seconds,
                        'auto_reset_enabled' => $auto_reset_enabled
                    ]);
                } catch (Exception $e) {
                    handleError('Error al actualizar configuración: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'get_timer_history':
            if ($request_method === 'GET' || $request_method === 'POST') {
                try {
                    // Ensure timer_history table exists
                    $createTable = "CREATE TABLE IF NOT EXISTS timer_history (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        user_id INT NOT NULL,
                        username VARCHAR(255) NOT NULL,
                        completed_time INT NOT NULL,
                        operator_name VARCHAR(255) NOT NULL,
                        completion_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        INDEX idx_user_id (user_id),
                        INDEX idx_completion_date (completion_date)
                    )";
                    $db->exec($createTable);

                    $stmt = $db->prepare("
                        SELECT * FROM timer_history 
                        ORDER BY completion_date DESC 
                        LIMIT 100
                    ");
                    $stmt->execute();
                    $history = $stmt->fetchAll();

                    handleSuccess($history);
                } catch (Exception $e) {
                    handleError('Error al obtener historial: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'clear_timer_history':
            if ($request_method === 'POST') {
                try {
                    $stmt = $db->prepare("DELETE FROM timer_history");
                    $stmt->execute();

                    handleSuccess([]);
                } catch (Exception $e) {
                    handleError('Error al limpiar historial: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        case 'complete_timer':
            if ($request_method === 'POST') {
                try {
                    session_start();
                    $user_id = $input['user_id'] ?? null;
                    $completed_time = intval($input['completed_time'] ?? 0);
                    $operator_name = $_SESSION['username'] ?? 'Sistema';

                    if (!$user_id || $completed_time <= 0) {
                        handleError('Datos de completación inválidos', 400);
                    }

                    // Get user information
                    $stmt = $db->prepare("SELECT habbo_username FROM users WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();

                    if (!$user) {
                        handleError('Usuario no encontrado', 404);
                    }

                    // Ensure timer_history table exists
                    $createTable = "CREATE TABLE IF NOT EXISTS timer_history (
                        id INT PRIMARY KEY AUTO_INCREMENT,
                        user_id INT NOT NULL,
                        username VARCHAR(255) NOT NULL,
                        completed_time INT NOT NULL,
                        operator_name VARCHAR(255) NOT NULL,
                        completion_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        INDEX idx_user_id (user_id),
                        INDEX idx_completion_date (completion_date)
                    )";
                    $db->exec($createTable);

                    // Add to history
                    $stmt = $db->prepare("
                        INSERT INTO timer_history (user_id, username, completed_time, operator_name) 
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$user_id, $user['habbo_username'], $completed_time, $operator_name]);

                    // Remove from active timers
                    $stmt = $db->prepare("DELETE FROM user_timers WHERE user_id = ?");
                    $stmt->execute([$user_id]);

                    handleSuccess([
                        'user_id' => $user_id,
                        'username' => $user['habbo_username'],
                        'completed_time' => $completed_time,
                        'operator_name' => $operator_name
                    ]);
                } catch (Exception $e) {
                    handleError('Error al completar timer: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        default:
            handleError('Acción no encontrada', 404);
            break;
    }
} else {
    // Fallback to endpoint routing
    switch ($endpoint) {
        case '/ranks':
            if ($request_method === 'GET') {
                try {
                    $stmt = $db->prepare("SELECT * FROM ranks ORDER BY level ASC");
                    $stmt->execute();
                    $ranks = $stmt->fetchAll();
                    echo json_encode($ranks);
                } catch (Exception $e) {
                    handleError('Error al obtener rangos: ' . $e->getMessage());
                }
            } else {
                handleError('Método no permitido', 405);
            }
            break;

        default:
            http_response_code(404);
            echo json_encode(['error' => 'Endpoint not found']);
            break;
    }
}
?>
