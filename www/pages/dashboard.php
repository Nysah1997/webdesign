<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Include database configuration
include '../config/database.php';

try {
    $database = new Database(__DIR__ . '/../config/config.php');
    $db = $database->getConnection();

    // Get user information
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user) {
        session_destroy();
        header('Location: ../index.php');
        exit();
    }

} catch (Exception $e) {
    error_log('Dashboard error: ' . $e->getMessage());
    $error = 'Database connection error';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo htmlspecialchars($dynamicTitle ?? 'Reino de Habbo'); ?></title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cinzel+Decorative:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/main.css">
    <style>
        /* Custom styles for this page */
    </style>
</head>
<body class="medieval-bg">
    <!-- Navigation -->
    <nav class="glass border-b border-white/20 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <div class="crown-icon text-yellow-400">
                        <svg class="icon-large" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 6l4 6h5l-7-11zm0 0L8 12H3l7-11zM2 12h20l-2 7H4z"/>
                        </svg>
                    </div>
                    <?php
                    // Get dynamic title from database
                    try {
                        $contentStmt = $db->prepare("SELECT content_value FROM site_content WHERE content_key = 'main_title'");
                        $contentStmt->execute();
                        $titleResult = $contentStmt->fetch();
                        $dynamicTitle = $titleResult ? $titleResult['content_value'] : 'Reino de Habbo';
                    } catch (Exception $e) {
                        $dynamicTitle = 'Reino de Habbo';
                    }
                    ?>
                    <h1 class="text-2xl font-cinzel-decorative font-bold text-yellow-400"><?php echo htmlspecialchars($dynamicTitle); ?></h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-300">Welcome, <strong class="text-yellow-400"><?php echo htmlspecialchars($user['habbo_username']); ?></strong></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar expanded fixed left-0 top-20 bottom-0 glass border-r border-white/20 z-40 overflow-hidden flex flex-col">
        <div class="p-4 flex-1">
            <div class="space-y-1">
                <!-- Dashboard -->
                <div class="sidebar-item active p-3 cursor-pointer" data-section="dashboard">
                    <div class="flex items-center space-x-3">
                        <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a.999.999 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13z"/>
                        </svg>
                        <span class="menu-text font-medium">Dashboard</span>
                    </div>
                </div>

                <!-- Perfil -->
                <div class="sidebar-item p-3 cursor-pointer" data-section="perfil">
                    <div class="flex items-center space-x-3">
                        <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                        <span class="menu-text font-medium">Mi Perfil</span>
                    </div>
                </div>

                <?php if (in_array($user['role'], ['administrador', 'desarrollador'])): ?>
                <!-- Editor de Contenido -->
                <div class="sidebar-item p-3 cursor-pointer" data-section="editor">
                    <div class="flex items-center space-x-3">
                        <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                        <span class="menu-text font-medium">Editor de Contenido</span>
                    </div>
                </div>

                <!-- Gestión de Usuarios -->
                <div class="sidebar-item p-3 cursor-pointer" data-section="usuarios">
                    <div class="flex items-center space-x-3">
                        <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A1.997 1.997 0 0 0 18.06 7h-.72c-.8 0-1.54.5-1.85 1.26l-1.92 5.74c-.15.45.15.95.6 1.05.45.1.9-.15 1-.6L16.5 11h.5v9h3zM12.5 11.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9.5c0-.8-.7-1.5-1.5-1.5S6 8.7 6 9.5V15H7.5v7h2zm6.5-12c.83 0 1.5-.67 1.5-1.5S14.83 7.5 14 7.5s-1.5.67-1.5 1.5.67 1.5 1.5 1.5z"/>
                        </svg>
                        <span class="menu-text font-medium">Gestión de Usuarios</span>
                    </div>
                </div>

                <!-- Configuración del Cronómetro -->
                <div class="sidebar-item p-3 cursor-pointer" data-section="timer-config">
                    <div class="flex items-center space-x-3">
                        <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M15,1H9V3H15M11,14H13V8H11M19.03,7.39L20.45,5.97C20,5.46 19.55,5 19.04,4.56L17.62,6C16.07,4.74 14.12,4 12,4A9,9 0 0,0 3,13A9,9 0 0,0 12,22C17,22 21,17.97 21,13C21,10.88 20.26,8.93 19.03,7.39Z"/>
                        </svg>
                        <span class="menu-text font-medium">Config. Cronómetro</span>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Logout at bottom -->
        <div class="p-4 border-t border-white/20">
            <div class="sidebar-item p-3 cursor-pointer" id="logout-btn" data-action="logout">
                <div class="flex items-center space-x-3">
                    <svg class="icon" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.59L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
                    </svg>
                    <span class="menu-text font-medium text-red-400">Logout</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main id="main-content" class="main-content ml-64 p-8">
        <?php if (isset($error)): ?>
            <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Dashboard Section -->
        <section id="dashboard-section" class="content-section">
            <div class="glass rounded-2xl p-8 mb-8">
                <div class="text-center">
                    <div class="text-yellow-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a.999.999 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-cinzel-decorative font-bold text-yellow-400 mb-2">
                        Dashboard
                    </h2>
                    <p class="text-gray-300">Panel de control principal</p>
                    <div class="mt-8 p-8 bg-white/5 rounded-xl border border-white/10">
                        <p class="text-gray-400">Esta sección está en desarrollo...</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Perfil Section -->
        <section id="perfil-section" class="content-section hidden">
            <!-- Profile Header -->
            <div class="glass rounded-2xl p-8 mb-8">
                <div class="text-center mb-8">
                    <div class="text-yellow-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-cinzel-decorative font-bold text-yellow-400 mb-2">
                        Mi Perfil
                    </h2>
                    <p class="text-gray-300">Reino de Habbo</p>
                </div>
            </div>

            <!-- Professional User Profile Card -->
            <div class="glass rounded-2xl p-8 mb-8">
                <div class="flex flex-col lg:flex-row items-center lg:items-start gap-8">
                    <!-- Avatar Section -->
                    <div class="flex-shrink-0">
                        <div class="relative avatar-container">
                            <div class="w-48 h-64 rounded-2xl overflow-hidden border-3 border-yellow-400/30 shadow-2xl bg-gradient-to-br from-gray-800 to-gray-900 avatar-frame flex items-center justify-center">
                                <img src="https://www.habbo.es/habbo-imaging/avatarimage?img_format=png&user=<?php echo urlencode($user['habbo_username']); ?>&direction=2&head_direction=2&size=l&gesture=std&action=wave" 
                                     alt="Avatar de <?php echo htmlspecialchars($user['habbo_username']); ?>" 
                                     class="max-w-full max-h-full object-contain avatar-image"
                                     id="user-avatar"
                                     data-username="<?php echo htmlspecialchars($user['habbo_username']); ?>"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center text-white font-bold text-6xl" style="display: none;">
                                    <?php echo strtoupper(substr($user['habbo_username'], 0, 1)); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Information -->
                    <div class="flex-1 w-full">
                        <div class="text-center lg:text-left mb-6">
                            <h3 class="text-4xl font-cinzel font-bold text-white mb-2">
                                <?php echo htmlspecialchars($user['habbo_username']); ?>
                            </h3>
                            <p class="text-gray-400 text-lg">Usuario del Reino de Habbo</p>
                        </div>

                        <!-- Professional Information Grid -->
                        <div class="grid md:grid-cols-1 gap-6">
                            <div class="space-y-4">
                                <!-- Mission Section -->
                                <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                                    <div class="flex items-center gap-4">
                                        <span class="text-gray-400 font-medium">Misión:</span>
                                        <div class="flex items-center gap-2">
                                            <span class="text-white font-semibold" id="mission-text">Marroquí [R;M]</span>
                                            <button onclick="copyMission()" class="text-yellow-400 hover:text-yellow-300 transition-colors p-1 rounded" title="Copiar misión">
                                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rank Section -->
                                <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                                    <div class="flex items-center gap-4">
                                        <span class="text-gray-400 font-medium">Rango:</span>
                                        <?php 
                                        $roleNames = [
                                            'usuario' => 'Usuario',
                                            'operador' => 'Operador', 
                                            'administrador' => 'Administrador',
                                            'desarrollador' => 'Desarrollador'
                                        ];

                                        $roleColors = [
                                            'usuario' => 'text-blue-400 bg-blue-400/10 border-blue-400/20',
                                            'operador' => 'text-green-400 bg-green-400/10 border-green-400/20',
                                            'administrador' => 'text-red-400 bg-red-400/10 border-red-400/20',
                                            'desarrollador' => 'text-purple-400 bg-purple-400/10 border-purple-400/20'
                                        ];

                                        $roleName = $roleNames[$user['role']] ?? ucfirst($user['role']);
                                        $roleColorClass = $roleColors[$user['role']] ?? 'text-yellow-400 bg-yellow-400/10 border-yellow-400/20';
                                        ?>
                                        <span class="<?php echo $roleColorClass; ?> font-semibold px-3 py-1 rounded-full border">
                                            <?php echo htmlspecialchars($roleName); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Editor de Contenido Section -->
        <?php if (in_array($user['role'], ['administrador', 'desarrollador'])): ?>
        <section id="editor-section" class="content-section hidden">
            <div class="glass rounded-2xl p-8 mb-8">
                <div class="text-center mb-8">
                    <div class="text-yellow-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-cinzel-decorative font-bold text-yellow-400 mb-2">
                        Editor de Contenido
                    </h2>
                    <p class="text-gray-300">Edita los textos y títulos de la página principal</p>
                </div>
            </div>

            <!-- Content Editor Form -->
            <div class="glass rounded-2xl p-8">
                <form id="content-editor-form" class="space-y-6">
                    <!-- Título Principal -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">Título Principal del Reino</label>
                        <input type="text" id="main-title" 
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                               placeholder="Welcome to Reino de Habbo" 
                               value="Welcome to Reino de Habbo">
                    </div>

                    <!-- Descripción Principal -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">Descripción Principal</label>
                        <textarea id="main-description" rows="4"
                                  class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                                  placeholder="Descripción del reino...">Enter a legendary medieval kingdom where honor defines your destiny. Rise through ancient ranks, forge powerful alliances, and command respect in the most prestigious virtual realm ever created. Your journey from commoner to royalty starts here.</textarea>
                    </div>

                    <!-- Características -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">Características del Reino</label>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <input type="text" id="feature-1" 
                                       class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                                       placeholder="Medieval Combat" 
                                       value="Medieval Combat">
                            </div>
                            <div>
                                <input type="text" id="feature-2" 
                                       class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                                       placeholder="Kingdom Building" 
                                       value="Kingdom Building">
                            </div>
                            <div>
                                <input type="text" id="feature-3" 
                                       class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                                       placeholder="Royal Hierarchy" 
                                       value="Royal Hierarchy">
                            </div>
                        </div>
                    </div>

                    <!-- Footer Text -->
                    <div>
                        <label class="block text-gray-300 text-sm font-medium mb-2">Texto del Footer</label>
                        <input type="text" id="footer-text" 
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                               placeholder="Una comunidad medieval virtual" 
                               value="Una comunidad medieval virtual">
                    </div>

                    <!-- Botones de Acción -->
                    <div class="flex gap-4 pt-4">
                        <button type="submit" 
                                class="px-6 py-3 rounded-lg royal-gradient text-black font-semibold hover:scale-105 transition-transform">
                            Guardar Cambios
                        </button>
                        <button type="button" id="reset-content" 
                                class="px-6 py-3 rounded-lg bg-gray-600 text-white hover:bg-gray-700 transition-colors">
                            Restablecer
                        </button>
                    </div>
                </form>
            </div>
        </section>
        <?php endif; ?>

        <!-- Gestión de Usuarios Section -->
        <?php if (in_array($user['role'], ['administrador', 'desarrollador'])): ?>
        <section id="usuarios-section" class="content-section hidden">
            <div class="glass rounded-2xl p-8 mb-8">
                <div class="text-center mb-8">
                    <div class="text-yellow-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A1.997 1.997 0 0 0 18.06 7h-.72c-.8 0-1.54.5-1.85 1.26l-1.92 5.74c-.15.45.15.95.6 1.05.45.1.9-.15 1-.6L16.5 11h.5v9h3zM12.5 11.5c.83 0 1.5-.67 1.5-1.5s-.67-1.5-1.5-1.5S11 9.17 11 10s.67 1.5 1.5 1.5zM5.5 6c1.11 0 2-.89 2-2s-.89-2-2-2-2 .89-2 2 .89 2 2 2zm2 16v-7H9V9.5c0-.8-.7-1.5-1.5-1.5S6 8.7 6 9.5V15H7.5v7h2zm6.5-12c.83 0 1.5-.67 1.5-1.5S14.83 7.5 14 7.5s-1.5.67-1.5 1.5.67 1.5 1.5 1.5z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-cinzel-decorative font-bold text-yellow-400 mb-2">
                        Gestión de Usuarios
                    </h2>
                    <p class="text-gray-300">Administra el tiempo de los usuarios registrados</p>
                </div>
            </div>

            <!-- User Search -->
            <div class="glass rounded-2xl p-6 mb-6">
                <div class="flex items-center space-x-4">
                    <div class="flex-1">
                        <input type="text" id="user-search" 
                               class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                               placeholder="Buscar usuario por nombre...">
                    </div>
                    <button id="search-btn" 
                            class="px-6 py-3 rounded-lg royal-gradient text-black font-semibold hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Users Table -->
            <div class="glass rounded-2xl p-6">
                <div class="users-table-container glass-scrollbar">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-white/20">
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Usuario</th>
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Operador</th>
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Tiempo Actual</th>
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Estado</th>
                                <th class="text-center py-4 px-4 text-gray-300 font-medium">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="users-table-body">
                            <!-- Users will be loaded here dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Configuración del Cronómetro Section -->
        <?php if (in_array($user['role'], ['administrador', 'desarrollador'])): ?>
        <section id="timer-config-section" class="content-section hidden">
            <div class="glass rounded-2xl p-8 mb-8">
                <div class="text-center mb-8">
                    <div class="text-yellow-400 mb-4">
                        <svg class="w-16 h-16 mx-auto" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M15,1H9V3H15M11,14H13V8H11M19.03,7.39L20.45,5.97C20,5.46 19.55,5 19.04,4.56L17.62,6C16.07,4.74 14.12,4 12,4A9,9 0 0,0 3,13A9,9 0 0,0 12,22C17,22 21,17.97 21,13C21,10.88 20.26,8.93 19.03,7.39Z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-cinzel-decorative font-bold text-yellow-400 mb-2">
                        Configuración del Cronómetro
                    </h2>
                    <p class="text-gray-300">Administra los límites de tiempo y configuraciones del sistema</p>
                </div>
            </div>

            <!-- Timer Configuration Panel -->
            <div class="grid lg:grid-cols-2 gap-8 mb-8">
                <!-- Configuration Settings -->
                <div class="glass rounded-2xl p-6">
                    <h3 class="text-xl font-cinzel font-bold text-yellow-400 mb-6">Configuraciones</h3>
                    
                    <form id="timer-config-form" class="space-y-6">
                        <!-- Max Time Setting -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">Tiempo Máximo (segundos)</label>
                            <div class="flex items-center space-x-4">
                                <input type="number" id="max-time-seconds" 
                                       class="flex-1 px-4 py-3 rounded-lg bg-gray-800 text-white border border-gray-600 focus:border-yellow-400 focus:outline-none"
                                       placeholder="0 = Sin límite" 
                                       min="0" step="1">
                                <div class="text-gray-400 text-sm">
                                    <span id="max-time-display">00:00:00</span>
                                </div>
                            </div>
                            <p class="text-gray-500 text-xs mt-1">Si es 0, no habrá límite de tiempo</p>
                        </div>

                        <!-- Auto Reset Setting -->
                        <div>
                            <label class="flex items-center space-x-3">
                                <input type="checkbox" id="auto-reset-enabled" 
                                       class="w-5 h-5 text-yellow-400 bg-gray-800 border-gray-600 rounded focus:ring-yellow-400 focus:ring-2">
                                <span class="text-gray-300 font-medium">Auto-resetear cuando se alcance el límite</span>
                            </label>
                            <p class="text-gray-500 text-xs mt-1 ml-8">Al alcanzar el tiempo máximo, se reinicia automáticamente a 0 y se guarda en el historial</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-4 pt-4">
                            <button type="submit" 
                                    class="px-6 py-3 rounded-lg royal-gradient text-black font-semibold hover:scale-105 transition-transform">
                                Guardar Configuración
                            </button>
                            <button type="button" id="reset-timer-config" 
                                    class="px-6 py-3 rounded-lg bg-gray-600 text-white hover:bg-gray-700 transition-colors">
                                Restablecer
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Current Status -->
                <div class="glass rounded-2xl p-6">
                    <h3 class="text-xl font-cinzel font-bold text-yellow-400 mb-6">Estado Actual</h3>
                    
                    <div class="space-y-4">
                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Tiempo Máximo:</span>
                                <span class="text-white font-mono text-lg" id="current-max-time">00:00:00</span>
                            </div>
                        </div>
                        
                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Auto-reset:</span>
                                <span class="font-medium" id="current-auto-reset">
                                    <span class="text-red-400">Deshabilitado</span>
                                </span>
                            </div>
                        </div>

                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Usuarios Activos:</span>
                                <span class="text-yellow-400 font-bold" id="active-users-count">0</span>
                            </div>
                        </div>

                        <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-300">Completados Hoy:</span>
                                <span class="text-green-400 font-bold" id="completed-today-count">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timer History -->
            <div class="glass rounded-2xl p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-cinzel font-bold text-yellow-400">Historial de Usuarios Completados</h3>
                    <button id="clear-history-btn" 
                            class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors text-sm">
                        Limpiar Historial
                    </button>
                </div>
                
                <div class="timer-history-container glass-scrollbar">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-white/20">
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Usuario</th>
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Tiempo Completado</th>
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Operador</th>
                                <th class="text-left py-4 px-4 text-gray-300 font-medium">Fecha</th>
                            </tr>
                        </thead>
                        <tbody id="timer-history-body">
                            <!-- History entries will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <?php endif; ?>


    </main>

    <!-- Custom JavaScript -->
    <script src="../js/main.js"></script>
    <script>
        // Function to copy mission text
        function copyMission() {
            const missionText = document.getElementById('mission-text').textContent;
            navigator.clipboard.writeText(missionText).then(function() {
                // Show success feedback
                const button = event.target.closest('button');
                const originalHTML = button.innerHTML;
                button.innerHTML = `
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                `;
                button.classList.add('text-green-400');

                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.classList.remove('text-green-400');
                    button.classList.add('text-yellow-400');
                }, 1500);
            }).catch(function(err) {
                console.error('Error al copiar: ', err);
            });
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const usersTableBody = document.getElementById('users-table-body');
            const userSearchInput = document.getElementById('user-search');
            const searchButton = document.getElementById('search-btn');

            // Function to fetch users data
            async function fetchUsers(searchTerm = '') {
                try {
                    const response = await fetch(`/admin/api/users?search=${searchTerm}`);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    const users = await response.json();
                    displayUsers(users);
                } catch (error) {
                    console.error('Could not fetch users:', error);
                    usersTableBody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-400">Error loading users.</td></tr>`;
                }
            }

            // Function to display users in the table
            function displayUsers(users) {
                usersTableBody.innerHTML = ''; // Clear existing data
                if (users.length === 0) {
                    usersTableBody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-400">No users found.</td></tr>`;
                    return;
                }

                users.forEach(user => {
                    const row = document.createElement('tr');
                    row.className = 'border-b border-white/20';
                    row.innerHTML = `
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-4">
                                <img src="https://www.habbo.es/habbo-imaging/avatarimage?img_format=png&user=${encodeURIComponent(user.habbo_username)}&direction=2&head_direction=2&size=l&headonly=1" 
                                     alt="${user.habbo_username}" class="w-12 h-12 rounded-lg border border-yellow-400/30"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="w-12 h-12 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center text-white font-bold text-xl rounded-lg border border-yellow-400/30" style="display: none;">
                                    ${user.habbo_username.charAt(0).toUpperCase()}
                                </div>
                                <span class="text-white font-medium">${user.habbo_username}</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">${user.is_operator ? '<span class="text-green-400">Yes</span>' : '<span class="text-red-400">No</span>'}</td>
                        <td class="py-4 px-4">${user.current_time}</td>
                        <td class="py-4 px-4">${user.status}</td>
                        <td class="py-4 px-4 text-center">
                            <button class="bg-yellow-500 hover:bg-yellow-700 text-black font-bold py-2 px-4 rounded">
                                Edit
                            </button>
                        </td>
                    `;
                    usersTableBody.appendChild(row);
                });
            }

            // Initial fetch of users
            fetchUsers();

            // Search functionality
            searchButton.addEventListener('click', function() {
                const searchTerm = userSearchInput.value;
                fetchUsers(searchTerm);
            });
        });
    </script>
</body>
</html>