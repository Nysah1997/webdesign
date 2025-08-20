// Reino de Habbo - Optimized Main JavaScript

// API Configuration
const API_BASE = 'api/auth.php';

// Optimized utility functions with caching
const Utils = {
    cache: new Map(),

    createCard(className, content) {
        const card = document.createElement('div');
        card.className = `glass glass-hover rounded-2xl p-6 ${className}`;
        card.innerHTML = content;
        return card;
    },

    getRankIcon(rankName) {
        if (this.cache.has(`icon_${rankName}`)) {
            return this.cache.get(`icon_${rankName}`);
        }

        const icons = {
            'Campesino': '🌾',
            'Comerciante': '💰',
            'Caballero': '⚔️',
            'Noble': '🏰',
            'Duque': '👑',
            'Rey': '👑',
            'Reina': '👑'
        };

        const icon = icons[rankName] || '🛡️';
        this.cache.set(`icon_${rankName}`, icon);
        return icon;
    },

    getRankColor(rankName) {
        if (this.cache.has(`color_${rankName}`)) {
            return this.cache.get(`color_${rankName}`);
        }

        const colors = {
            'Campesino': 'text-yellow-700',
            'Comerciante': 'text-blue-400',
            'Caballero': 'text-green-400',
            'Noble': 'text-purple-400',
            'Duque': 'text-red-400',
            'Rey': 'text-yellow-400',
            'Reina': 'text-yellow-400'
        };

        const color = colors[rankName] || 'text-gray-400';
        this.cache.set(`color_${rankName}`, color);
        return icon;
    }
};

// Optimized message functions
const MessageManager = {
    show(containerId, message, type = 'error') {
        const container = document.getElementById(containerId);
        if (container) {
            container.innerHTML = `<div class="${type === 'success' ? 'success-message' : 'error-message'} p-3 rounded mb-4">${message}</div>`;
        }
    },

    clear(containerId) {
        const container = document.getElementById(containerId);
        if (container) {
            container.innerHTML = '';
        }
    }
};

// Role management utilities
const RoleManager = {
    validRoles: ['usuario', 'operador', 'administrador', 'desarrollador'],

    displayNames: {
        'usuario': 'Usuario',
        'operador': 'Operador',
        'administrador': 'Administrador',
        'desarrollador': 'Desarrollador'
    },

    isValid(role) {
        return this.validRoles.includes(role);
    },

    getDisplayName(role) {
        return this.displayNames[role] || role;
    }
};

// Password validation with better performance
function isPasswordSecure(password) {
    return password.length >= 8 &&
           /[a-z]/.test(password) &&
           /[A-Z]/.test(password) &&
           /\d/.test(password) &&
           /[!@#$%^&*(),.?":{}|<>]/.test(password);
}

// Optimized modal functions with hardware acceleration
const ModalManager = {
    open(modalId) {
        console.log('Opening modal:', modalId);
        const modal = document.getElementById(modalId);
        if (modal) {
            console.log('Modal found, showing...');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Add animation classes if they exist
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.add('show');
            }
            modal.classList.add('show');
        } else {
            console.error('Modal not found:', modalId);
        }
    },

    close(modalId) {
        console.log('Closing modal:', modalId);
        const modal = document.getElementById(modalId);
        if (modal) {
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.remove('show');
            }
            modal.classList.remove('show');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }, 150);
        }
    }
};

// Optimized sidebar with throttled events
const SidebarManager = {
    initialize() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('main-content');

        if (!sidebar || !mainContent) return;

        // Initialize as collapsed for better performance
        sidebar.classList.add('collapsed');
        sidebar.classList.remove('expanded');
        mainContent.style.marginLeft = '4rem';

        let isExpanded = false;
        let timeoutId = null;

        // Throttled hover handlers
        const handleMouseEnter = () => {
            if (timeoutId) clearTimeout(timeoutId);
            if (!isExpanded) {
                isExpanded = true;
                sidebar.classList.remove('collapsed');
                sidebar.classList.add('expanded');
                mainContent.style.marginLeft = '16rem';
            }
        };

        const handleMouseLeave = () => {
            timeoutId = setTimeout(() => {
                if (isExpanded) {
                    isExpanded = false;
                    sidebar.classList.add('collapsed');
                    sidebar.classList.remove('expanded');
                    mainContent.style.marginLeft = '4rem';
                }
            }, 300);
        };

        sidebar.addEventListener('mouseenter', handleMouseEnter, { passive: true });
        sidebar.addEventListener('mouseleave', handleMouseLeave, { passive: true });

        // Optimized resize handler
        const handleResize = () => {
            if (window.innerWidth < 768) {
                sidebar.classList.add('collapsed');
                sidebar.classList.remove('expanded');
                mainContent.style.marginLeft = '4rem';
                isExpanded = false;
            }
        };

        window.addEventListener('resize', handleResize, { passive: true });
        handleResize();
    }
};

// Section switching with optimized performance
function switchSection(sectionName) {
    // Use more efficient query and batch DOM operations
    const sections = document.querySelectorAll('.content-section');
    const sidebarItems = document.querySelectorAll('.sidebar-item');

    // Batch hide operations
    sections.forEach(section => section.classList.add('hidden'));
    sidebarItems.forEach(item => item.classList.remove('active'));

    // Show target section
    const targetSection = document.getElementById(`${sectionName}-section`);
    if (targetSection) {
        targetSection.classList.remove('hidden');
    }

    // Update active sidebar item
    const activeItem = document.querySelector(`[data-section="${sectionName}"]`);
    if (activeItem) {
        activeItem.classList.add('active');
    }

    // Initialize UserManager when usuarios section is shown
    if (sectionName === 'usuarios' && window.UserManager) {
        if (!window.UserManager.initialized) {
            console.log('Initializing UserManager for usuarios section');
            window.UserManager.initialize();
            window.UserManager.initialized = true;
        } else {
            // Always reload users and config to ensure fresh data
            console.log('Reloading users for usuarios section');
            window.UserManager.loadUsers();
            window.UserManager.loadTimerConfig();
        }
    }

    // Initialize TimerConfigManager when timer-config section is shown
    if (sectionName === 'timer-config' && window.TimerConfigManager) {
        if (!window.TimerConfigManager.initialized) {
            console.log('Initializing TimerConfigManager for timer-config section');
            window.TimerConfigManager.initialize();
        } else {
            // Always reload config to ensure fresh data
            console.log('Reloading timer config for timer-config section');
            window.TimerConfigManager.loadConfig();
            window.TimerConfigManager.loadHistory();
        }
    }
}

// Authentication Manager
const AuthManager = {
    initialized: false,

    initialize() {
        if (this.initialized) return;
        this.initialized = true;

        console.log('Initializing AuthManager...');

        // Modal triggers
        const userMenuBtn = document.getElementById('user-menu-btn');
        const registerBtnNav = document.getElementById('register-btn-nav');

        console.log('User menu btn:', userMenuBtn);
        console.log('Register btn:', registerBtnNav);

        if (userMenuBtn) {
            userMenuBtn.addEventListener('click', (e) => {
                e.preventDefault();
                console.log('Opening login modal');
                ModalManager.open('login-modal');
            });
        }

        if (registerBtnNav) {
            registerBtnNav.addEventListener('click', (e) => {
                e.preventDefault();
                console.log('Opening register modal');
                ModalManager.open('register-modal');
            });
        }

        // Close modal buttons
        const closeLogin = document.getElementById('close-login');
        const closeRegister = document.getElementById('close-register');

        if (closeLogin) {
            closeLogin.addEventListener('click', (e) => {
                e.preventDefault();
                ModalManager.close('login-modal');
            });
        }

        if (closeRegister) {
            closeRegister.addEventListener('click', (e) => {
                e.preventDefault();
                ModalManager.close('register-modal');
            });
        }

        // Switch between modals
        const switchToRegister = document.getElementById('switch-to-register');
        const switchToLogin = document.getElementById('switch-to-login');

        if (switchToRegister) {
            switchToRegister.addEventListener('click', (e) => {
                e.preventDefault();
                ModalManager.close('login-modal');
                setTimeout(() => ModalManager.open('register-modal'), 100);
            });
        }

        if (switchToLogin) {
            switchToLogin.addEventListener('click', (e) => {
                e.preventDefault();
                ModalManager.close('register-modal');
                setTimeout(() => ModalManager.open('login-modal'), 100);
            });
        }

        // Form submissions
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        const verifyBtn = document.getElementById('verify-account-btn');

        if (loginForm) {
            loginForm.addEventListener('submit', this.handleLogin.bind(this));
        }

        if (registerForm) {
            registerForm.addEventListener('submit', this.handleRegister.bind(this));
        }

        if (verifyBtn) {
            verifyBtn.addEventListener('click', this.handleVerification.bind(this));
        }

        // Click outside to close modals
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-overlay')) {
                ModalManager.close('login-modal');
                ModalManager.close('register-modal');
            }
        });

        // Escape key to close modals
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                ModalManager.close('login-modal');
                ModalManager.close('register-modal');
            }
        });
    },

    handleLogin(e) {
        e.preventDefault();
        MessageManager.clear('login-messages');

        const username = document.getElementById('login-username').value.trim();
        const password = document.getElementById('login-password').value;

        if (!username || !password) {
            MessageManager.show('login-messages', 'Por favor completa todos los campos');
            return;
        }

        // Show loading state immediately
        const submitBtn = e.target.querySelector('button[type="submit"]');
        const originalText = submitBtn?.textContent;
        if (submitBtn) submitBtn.textContent = 'Verificando...';

        fetch('api/auth.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'login',
                username: username,
                password: password
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Instant redirect without delay or success message
                window.location.replace('pages/dashboard.php');
            } else {
                if (submitBtn) submitBtn.textContent = originalText;
                MessageManager.show('login-messages', data.message);
            }
        })
        .catch(error => {
            if (submitBtn) submitBtn.textContent = originalText;
            console.error('Error:', error);
            MessageManager.show('login-messages', 'Error de conexión');
        });
    },

    handleRegister(e) {
        e.preventDefault();
        MessageManager.clear('register-messages');

        const username = document.getElementById('register-username').value.trim();
        const password = document.getElementById('register-password').value;
        const confirmPassword = document.getElementById('register-confirm-password').value;

        if (!username || !password || !confirmPassword) {
            MessageManager.show('register-messages', 'Por favor completa todos los campos');
            return;
        }

        if (password !== confirmPassword) {
            MessageManager.show('register-messages', 'Las contraseñas no coinciden');
            return;
        }

        if (password.length < 8) {
            MessageManager.show('register-messages', 'La contraseña debe tener al menos 8 caracteres');
            return;
        }

        fetch('api/auth.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'register',
                username: username,
                password: password
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Store verification data
                window.currentVerification = {
                    username: username,
                    code: data.data.verification_code
                };

                // Show verification code
                document.getElementById('verification-code-display').textContent = data.data.verification_code;
                document.getElementById('register-step-1').classList.add('hidden');
                document.getElementById('register-step-2').classList.remove('hidden');
            } else {
                MessageManager.show('register-messages', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            MessageManager.show('register-messages', 'Error de conexión');
        });
    },

    handleVerification() {
        if (!window.currentVerification) {
            MessageManager.show('register-messages', 'Error: No hay verificación pendiente');
            return;
        }

        fetch('api/auth.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'verify_account',
                username: window.currentVerification.username
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                MessageManager.show('register-messages', 'Cuenta verificada exitosamente. Redirigiendo...', 'success');
                setTimeout(() => {
                    window.location.href = 'pages/dashboard.php';
                }, 1500);
            } else {
                MessageManager.show('register-messages', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            MessageManager.show('register-messages', 'Error de conexión');
        });
    },

    logout() {
        // Clear client-side data instantly
        sessionStorage.clear();
        localStorage.clear();
        
        // Instant redirect - bypass server processing for speed
        document.cookie = "PHPSESSID=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
        window.location.replace('../index.php');
    }
};

// Content Editor Functions
const ContentEditor = {
    initialize() {
        const form = document.getElementById('content-editor-form');
        const resetBtn = document.getElementById('reset-content');

        if (form) {
            form.addEventListener('submit', this.saveContent);
            this.loadCurrentContent();
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', this.resetContent);
        }
    },

    loadCurrentContent() {
        fetch('../api/endpoints.php?action=get_content', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                const content = data.data;
                if (content.main_title) document.getElementById('main-title').value = content.main_title;
                if (content.main_description) document.getElementById('main-description').value = content.main_description;
                if (content.feature_1) document.getElementById('feature-1').value = content.feature_1;
                if (content.feature_2) document.getElementById('feature-2').value = content.feature_2;
                if (content.feature_3) document.getElementById('feature-3').value = content.feature_3;
                if (content.footer_text) document.getElementById('footer-text').value = content.footer_text;
            }
        })
        .catch(error => {
            console.error('Error loading content:', error);
        });
    },

    saveContent(e) {
        e.preventDefault();

        const formData = {
            main_title: document.getElementById('main-title').value,
            main_description: document.getElementById('main-description').value,
            feature_1: document.getElementById('feature-1').value,
            feature_2: document.getElementById('feature-2').value,
            feature_3: document.getElementById('feature-3').value,
            footer_text: document.getElementById('footer-text').value
        };

        // Send data to server with correct relative path
        fetch('../api/endpoints.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'update_content',
                data: formData
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                ContentEditor.showMessage('Contenido actualizado exitosamente', 'success');
                
                // Update the navigation title immediately
                const newTitle = document.getElementById('main-title').value;
                const navTitle = document.querySelector('nav h1');
                if (navTitle && newTitle) {
                    navTitle.textContent = newTitle;
                }
                
                // Update page title
                if (newTitle) {
                    document.title = newTitle + ' - Kingdom of Habbo';
                }
            } else {
                ContentEditor.showMessage(data.message || 'Error al actualizar contenido', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            ContentEditor.showMessage('Error de conexión', 'error');
        });
    },

    resetContent() {
        if (confirm('¿Estás seguro de que quieres restablecer todos los campos a sus valores predeterminados?')) {
            document.getElementById('main-title').value = 'Welcome to Reino de Habbo';
            document.getElementById('main-description').value = 'Enter a legendary medieval kingdom where honor defines your destiny. Rise through ancient ranks, forge powerful alliances, and command respect in the most prestigious virtual realm ever created. Your journey from commoner to royalty starts here.';
            document.getElementById('feature-1').value = 'Medieval Combat';
            document.getElementById('feature-2').value = 'Kingdom Building';
            document.getElementById('feature-3').value = 'Royal Hierarchy';
            document.getElementById('footer-text').value = 'Una comunidad medieval virtual';

            ContentEditor.showMessage('Contenido restablecido', 'success');
        }
    },

    showMessage(message, type) {
        const existingMessage = document.querySelector('.content-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `content-message ${type === 'success' ? 'success-message' : 'error-message'} mb-4 p-3 rounded`;
        messageDiv.textContent = message;

        const form = document.getElementById('content-editor-form');
        if (form) {
            form.insertBefore(messageDiv, form.firstChild);

            setTimeout(() => {
                messageDiv.remove();
            }, 5000);
        }
    }
};

// Copy mission text function
function copyMission() {
    const missionText = document.getElementById('mission-text')?.textContent;
    if (missionText) {
        navigator.clipboard.writeText(missionText).then(function() {
            const button = event.target.closest('button');
            if (button) {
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
            }
        }).catch(function(err) {
            console.error('Error al copiar: ', err);
        });
    }
}

// Timer Configuration Manager
const TimerConfigManager = {
    config: null,
    initialized: false,

    initialize() {
        if (this.initialized) return;
        this.initialized = true;

        this.loadConfig();
        this.setupEventListeners();
        this.loadHistory();
        
        // Update display every 30 seconds
        setInterval(() => {
            this.loadConfig();
        }, 30000);
    },

    setupEventListeners() {
        const form = document.getElementById('timer-config-form');
        const maxTimeInput = document.getElementById('max-time-seconds');
        const clearHistoryBtn = document.getElementById('clear-history-btn');
        const resetConfigBtn = document.getElementById('reset-timer-config');

        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.saveConfig();
            });
        }

        if (maxTimeInput) {
            maxTimeInput.addEventListener('input', (e) => {
                this.updateTimeDisplay(e.target.value);
            });
        }

        if (clearHistoryBtn) {
            clearHistoryBtn.addEventListener('click', () => {
                this.clearHistory();
            });
        }

        if (resetConfigBtn) {
            resetConfigBtn.addEventListener('click', () => {
                this.resetConfig();
            });
        }
    },

    async loadConfig() {
        try {
            const response = await fetch('../api/endpoints.php?action=get_timer_config');
            const data = await response.json();
            
            if (data.success) {
                this.config = data.data.config;
                this.updateUI(data.data);
            }
        } catch (error) {
            console.error('Error loading timer config:', error);
        }
    },

    async saveConfig() {
        try {
            const maxTimeSeconds = parseInt(document.getElementById('max-time-seconds').value) || 0;
            const autoResetEnabled = document.getElementById('auto-reset-enabled').checked;

            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'update_timer_config',
                    max_time_seconds: maxTimeSeconds,
                    auto_reset_enabled: autoResetEnabled
                })
            });

            const data = await response.json();
            if (data.success) {
                this.showMessage('Configuración guardada exitosamente', 'success');
                this.loadConfig();
            } else {
                this.showMessage(data.message, 'error');
            }
        } catch (error) {
            console.error('Error saving config:', error);
            this.showMessage('Error al guardar configuración', 'error');
        }
    },

    async loadHistory() {
        try {
            const response = await fetch('../api/endpoints.php?action=get_timer_history');
            const data = await response.json();
            
            if (data.success) {
                this.renderHistory(data.data);
            }
        } catch (error) {
            console.error('Error loading history:', error);
        }
    },

    async clearHistory() {
        if (!confirm('¿Estás seguro de que quieres limpiar todo el historial?')) {
            return;
        }

        try {
            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'clear_timer_history'
                })
            });

            const data = await response.json();
            if (data.success) {
                this.showMessage('Historial limpiado exitosamente', 'success');
                this.loadHistory();
                this.loadConfig(); // Refresh completed today count
            } else {
                this.showMessage(data.message, 'error');
            }
        } catch (error) {
            console.error('Error clearing history:', error);
            this.showMessage('Error al limpiar historial', 'error');
        }
    },

    resetConfig() {
        document.getElementById('max-time-seconds').value = '0';
        document.getElementById('auto-reset-enabled').checked = false;
        this.updateTimeDisplay(0);
        this.showMessage('Configuración restablecida', 'success');
    },

    updateUI(data) {
        const config = data.config;
        
        // Update form inputs
        if (document.getElementById('max-time-seconds')) {
            document.getElementById('max-time-seconds').value = config.max_time_seconds || 0;
        }
        if (document.getElementById('auto-reset-enabled')) {
            document.getElementById('auto-reset-enabled').checked = config.auto_reset_enabled == 1;
        }

        // Update current status display
        this.updateTimeDisplay(config.max_time_seconds || 0);
        
        const currentMaxTime = document.getElementById('current-max-time');
        if (currentMaxTime) {
            currentMaxTime.textContent = this.formatTime(config.max_time_seconds || 0);
        }

        const currentAutoReset = document.getElementById('current-auto-reset');
        if (currentAutoReset) {
            const enabled = config.auto_reset_enabled == 1;
            currentAutoReset.innerHTML = enabled 
                ? '<span class="text-green-400">Habilitado</span>' 
                : '<span class="text-red-400">Deshabilitado</span>';
        }

        const activeUsersCount = document.getElementById('active-users-count');
        if (activeUsersCount) {
            activeUsersCount.textContent = data.active_users || 0;
        }

        const completedTodayCount = document.getElementById('completed-today-count');
        if (completedTodayCount) {
            completedTodayCount.textContent = data.completed_today || 0;
        }
    },

    updateTimeDisplay(seconds) {
        const maxTimeDisplay = document.getElementById('max-time-display');
        if (maxTimeDisplay) {
            maxTimeDisplay.textContent = this.formatTime(seconds || 0);
        }
    },

    renderHistory(history) {
        const tbody = document.getElementById('timer-history-body');
        if (!tbody) return;

        if (history.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="4" class="py-8 px-4 text-center text-gray-400">
                        No hay historial de usuarios completados
                    </td>
                </tr>
            `;
        } else {
            tbody.innerHTML = history.map(entry => `
                <tr class="border-b border-white/10 hover:bg-white/5">
                    <td class="py-4 px-4">
                        <div class="flex items-center space-x-3">
                            <img src="https://www.habbo.es/habbo-imaging/avatarimage?img_format=png&user=${encodeURIComponent(entry.username)}&direction=2&head_direction=2&size=l&headonly=1" 
                                 alt="${entry.username}" class="w-8 h-8 rounded border border-yellow-400/30"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="w-8 h-8 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center text-white font-bold text-sm rounded border border-yellow-400/30" style="display: none;">
                                ${entry.username.charAt(0).toUpperCase()}
                            </div>
                            <span class="text-white font-medium">${entry.username}</span>
                        </div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="text-green-400 font-mono text-lg">${this.formatTime(entry.completed_time)}</span>
                    </td>
                    <td class="py-4 px-4 text-gray-300">${entry.operator_name}</td>
                    <td class="py-4 px-4 text-gray-300">${this.formatDate(entry.completion_date)}</td>
                </tr>
            `).join('');
        }
    },

    formatTime(seconds) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    },

    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('es-ES', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    },

    showMessage(message, type) {
        const existingMessage = document.querySelector('.timer-config-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        const messageDiv = document.createElement('div');
        messageDiv.className = `timer-config-message ${type === 'success' ? 'success-message' : 'error-message'} mb-4 p-3 rounded fixed top-4 right-4 z-50`;
        messageDiv.textContent = message;

        document.body.appendChild(messageDiv);

        setTimeout(() => {
            messageDiv.remove();
        }, 3000);
    }
};

// User Management System
const UserManager = {
    users: [],
    timers: new Map(),
    intervalIds: new Map(),
    maxTimeSeconds: 0,
    autoResetEnabled: false,

    initialize() {
        this.loadUsers();
        this.setupSearch();
        
        // Update timers every second
        setInterval(() => {
            this.updateActiveTimers();
        }, 1000);
    },

    async loadUsers() {
        try {
            const response = await fetch('../api/endpoints.php?action=get_users');
            const data = await response.json();
            
            if (data.success) {
                this.users = data.data || [];
                console.log('Users loaded:', this.users);
                // Load timer data for each user
                await this.loadTimerData();
                this.renderUsersTable();
            } else {
                console.error('Error loading users:', data.message);
                // Show empty table if no users
                this.users = [];
                this.renderUsersTable();
            }
        } catch (error) {
            console.error('Error loading users:', error);
            // Show empty table on error
            this.users = [];
            this.renderUsersTable();
        }
    },

    async loadTimerData() {
        // Load existing timer data from server
        try {
            const response = await fetch('../api/endpoints.php?action=get_timers');
            const data = await response.json();
            
            if (data.success) {
                data.data.forEach(timer => {
                    this.timers.set(timer.user_id, {
                        totalTime: parseInt(timer.total_time) || 0,
                        isRunning: timer.is_running == 1,
                        isPaused: timer.is_paused == 1,
                        startedBy: timer.started_by,
                        startTime: timer.is_running && !timer.is_paused ? Date.now() : null
                    });
                });
            }
        } catch (error) {
            console.error('Error loading timer data:', error);
        }

        // Load timer config for max time checking
        await this.loadTimerConfig();
    },

    async loadTimerConfig() {
        try {
            const response = await fetch('../api/endpoints.php?action=get_timer_config');
            const data = await response.json();
            
            if (data.success) {
                this.maxTimeSeconds = data.data.config.max_time_seconds || 0;
                this.autoResetEnabled = data.data.config.auto_reset_enabled == 1;
            }
        } catch (error) {
            console.error('Error loading timer config:', error);
            this.maxTimeSeconds = 0;
            this.autoResetEnabled = false;
        }
    },

    setupSearch() {
        const searchInput = document.getElementById('user-search');
        const searchBtn = document.getElementById('search-btn');

        if (searchInput) {
            // Clear previous event listeners
            searchInput.removeEventListener('input', this.handleSearchInput);
            
            // Store bound function reference for proper removal
            this.handleSearchInput = (e) => {
                const searchTerm = e.target.value.trim();
                this.filterUsers(searchTerm);
            };

            // Real-time search as user types
            searchInput.addEventListener('input', this.handleSearchInput);

            // Also search on Enter key
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const searchTerm = e.target.value.trim();
                    this.filterUsers(searchTerm);
                }
            });
        }

        if (searchBtn) {
            searchBtn.addEventListener('click', () => {
                const searchTerm = searchInput?.value.trim() || '';
                this.filterUsers(searchTerm);
            });
        }
    },

    filterUsers(searchTerm) {
        console.log('Filtering users with term:', searchTerm);
        console.log('Available users:', this.users);
        
        if (!searchTerm || searchTerm.trim() === '') {
            // If search is empty, show all users
            this.renderUsersTable(this.users);
        } else {
            // Filter users by habbo_username (case insensitive)
            const filteredUsers = this.users.filter(user => {
                if (!user.habbo_username) return false;
                const username = user.habbo_username.toLowerCase();
                const search = searchTerm.toLowerCase();
                return username.includes(search);
            });
            console.log('Filtered users:', filteredUsers);
            this.renderUsersTable(filteredUsers);
        }
    },

    renderUsersTable(usersToShow = null) {
        const tbody = document.getElementById('users-table-body');
        if (!tbody) return;

        const users = usersToShow || this.users;
        
        if (users.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="py-8 px-4 text-center text-gray-400">
                        No se encontraron usuarios registrados
                    </td>
                </tr>
            `;
        } else {
            tbody.innerHTML = users.map(user => this.createUserRow(user)).join('');
        }
    },

    createUserRow(user) {
        const timer = this.timers.get(user.id) || { 
            totalTime: 0, 
            isRunning: false, 
            isPaused: false, 
            startedBy: null,
            startTime: null 
        };
        
        const timeDisplay = this.formatTime(timer.totalTime);
        const status = timer.isRunning ? (timer.isPaused ? 'Pausado' : 'Activo') : 'Detenido';
        const statusColor = timer.isRunning ? (timer.isPaused ? 'text-yellow-400' : 'text-green-400') : 'text-gray-400';

        return `
            <tr class="border-b border-white/10 hover:bg-white/5">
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
                <td class="py-4 px-4 text-gray-300">
                    ${timer.startedBy || '-'}
                </td>
                <td class="py-4 px-4">
                    <span class="text-white font-mono text-lg" id="timer-${user.id}">
                        ${timeDisplay}
                    </span>
                </td>
                <td class="py-4 px-4">
                    <span class="${statusColor} font-medium">${status}</span>
                </td>
                <td class="py-4 px-4">
                    <div class="flex items-center justify-center space-x-2">
                        ${this.createActionButtons(user.id, timer)}
                    </div>
                </td>
            </tr>
        `;
    },

    createActionButtons(userId, timer) {
        if (!timer.isRunning) {
            // Show start button
            return `
                <button onclick="UserManager.startTimer(${userId})" 
                        class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white text-sm rounded transition-colors">
                    Iniciar
                </button>
                ${timer.totalTime > 0 ? `
                <button onclick="UserManager.cancelTimer(${userId})" 
                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition-colors">
                    Cancelar
                </button>
                ` : ''}
            `;
        } else if (timer.isPaused) {
            // Show resume, stop, cancel buttons
            return `
                <button onclick="UserManager.resumeTimer(${userId})" 
                        class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition-colors">
                    Reanudar
                </button>
                <button onclick="UserManager.stopTimer(${userId})" 
                        class="px-3 py-1 bg-gray-600 hover:bg-gray-700 text-white text-sm rounded transition-colors">
                    Detener
                </button>
                <button onclick="UserManager.cancelTimer(${userId})" 
                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition-colors">
                    Cancelar
                </button>
            `;
        } else {
            // Show pause, stop, cancel buttons
            return `
                <button onclick="UserManager.pauseTimer(${userId})" 
                        class="px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white text-sm rounded transition-colors">
                    Pausar
                </button>
                <button onclick="UserManager.stopTimer(${userId})" 
                        class="px-3 py-1 bg-gray-600 hover:bg-gray-700 text-white text-sm rounded transition-colors">
                    Detener
                </button>
                <button onclick="UserManager.cancelTimer(${userId})" 
                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded transition-colors">
                    Cancelar
                </button>
            `;
        }
    },

    async startTimer(userId) {
        try {
            // Get current user for started_by
            const currentUser = document.querySelector('[data-username]')?.dataset.username || 'Sistema';
            
            // Update local timer immediately for instant UI response
            const existingTimer = this.timers.get(userId);
            const timer = {
                totalTime: existingTimer?.totalTime || 0,
                isRunning: true,
                isPaused: false,
                startedBy: currentUser,
                startTime: Date.now()
            };
            this.timers.set(userId, timer);
            this.updateSingleUserRow(userId);

            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'start_timer',
                    user_id: userId
                })
            });

            const data = await response.json();
            if (data.success) {
                // Update with server data
                timer.totalTime = data.data.total_time || 0;
                timer.startedBy = data.data.started_by;
                this.updateSingleUserRow(userId);
            } else {
                console.error('Server error starting timer:', data.message);
                // Revert local changes if server failed
                this.timers.delete(userId);
                this.updateSingleUserRow(userId);
            }
        } catch (error) {
            console.error('Error starting timer:', error);
            // Revert local changes on error
            this.timers.delete(userId);
            this.updateSingleUserRow(userId);
        }
    },

    async pauseTimer(userId) {
        try {
            // Update local timer immediately for instant UI response
            const timer = this.timers.get(userId);
            if (timer && timer.isRunning && !timer.isPaused) {
                // Calculate current elapsed time and add to total
                const currentTime = Date.now();
                const elapsed = Math.floor((currentTime - timer.startTime) / 1000);
                timer.totalTime += elapsed;
                timer.isPaused = true;
                timer.startTime = null;
                this.updateSingleUserRow(userId);
            }

            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'pause_timer',
                    user_id: userId
                })
            });

            const data = await response.json();
            if (!data.success) {
                console.error('Server error pausing timer:', data.message);
                // Revert local changes if server failed
                if (timer) {
                    timer.isPaused = false;
                    timer.startTime = Date.now();
                    this.updateSingleUserRow(userId);
                }
            }
        } catch (error) {
            console.error('Error pausing timer:', error);
        }
    },

    async resumeTimer(userId) {
        try {
            // Update local timer immediately for instant UI response
            const timer = this.timers.get(userId);
            if (timer && timer.isRunning && timer.isPaused) {
                timer.isPaused = false;
                timer.startTime = Date.now();
                this.updateSingleUserRow(userId);
            }

            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'resume_timer',
                    user_id: userId
                })
            });

            const data = await response.json();
            if (!data.success) {
                console.error('Server error resuming timer:', data.message);
                // Revert local changes if server failed
                if (timer) {
                    timer.isPaused = true;
                    timer.startTime = null;
                    this.updateSingleUserRow(userId);
                }
            }
        } catch (error) {
            console.error('Error resuming timer:', error);
        }
    },

    async stopTimer(userId) {
        try {
            // Update local timer immediately for instant UI response
            const timer = this.timers.get(userId);
            if (timer) {
                // Calculate final time if timer was running
                if (timer.isRunning && !timer.isPaused) {
                    const currentTime = Date.now();
                    const elapsed = Math.floor((currentTime - timer.startTime) / 1000);
                    timer.totalTime += elapsed;
                }
                timer.isRunning = false;
                timer.isPaused = false;
                timer.startTime = null;
                this.updateSingleUserRow(userId);
            }

            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'stop_timer',
                    user_id: userId
                })
            });

            const data = await response.json();
            if (data.success && timer) {
                // Update with server's final time
                timer.totalTime = data.data.total_time;
                this.updateSingleUserRow(userId);
            }
        } catch (error) {
            console.error('Error stopping timer:', error);
        }
    },

    async cancelTimer(userId) {
        if (!confirm('¿Estás seguro de que quieres cancelar todo el tiempo de este usuario?')) {
            return;
        }

        try {
            // Update local timer immediately for instant UI response
            this.timers.delete(userId);
            this.updateSingleUserRow(userId);

            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'cancel_timer',
                    user_id: userId
                })
            });

            const data = await response.json();
            if (!data.success) {
                console.error('Server error canceling timer:', data.message);
                // Could restore timer from server if needed
            }
        } catch (error) {
            console.error('Error canceling timer:', error);
        }
    },

    async completeTimer(userId, completedTime) {
        try {
            // Get user info for history
            const user = this.users.find(u => u.id == userId);
            if (!user) return;

            // Update local timer immediately - remove from active timers
            this.timers.delete(userId);
            this.updateSingleUserRow(userId);

            // Send completion to server
            const response = await fetch('../api/endpoints.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    action: 'complete_timer',
                    user_id: userId,
                    completed_time: completedTime
                })
            });

            const data = await response.json();
            if (data.success) {
                // Show success message
                this.showCompletionMessage(user.habbo_username, completedTime);
                
                // Refresh timer config section if it's open
                if (window.TimerConfigManager && window.TimerConfigManager.initialized) {
                    window.TimerConfigManager.loadHistory();
                    window.TimerConfigManager.loadConfig();
                }
            } else {
                console.error('Server error completing timer:', data.message);
            }
        } catch (error) {
            console.error('Error completing timer:', error);
        }
    },

    showCompletionMessage(username, completedTime) {
        // Create and show completion notification
        const message = document.createElement('div');
        message.className = 'fixed top-4 right-4 bg-green-600 text-white p-4 rounded-lg shadow-lg z-50 max-w-sm';
        message.innerHTML = `
            <div class="flex items-center space-x-2">
                <svg class="w-6 h-6 text-green-200" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <div class="font-semibold">¡Tiempo Completado!</div>
                    <div class="text-sm text-green-200">
                        ${username} completó ${this.formatTime(completedTime)}
                    </div>
                </div>
            </div>
        `;
        
        document.body.appendChild(message);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            message.remove();
        }, 5000);
    },

    updateActiveTimers() {
        this.timers.forEach((timer, userId) => {
            if (timer.isRunning && !timer.isPaused) {
                const currentTime = Date.now();
                const elapsed = Math.floor((currentTime - timer.startTime) / 1000);
                const totalTime = timer.totalTime + elapsed;
                
                // Check if timer has reached maximum time
                if (this.maxTimeSeconds > 0 && totalTime >= this.maxTimeSeconds) {
                    // Auto-complete the timer
                    this.completeTimer(userId, this.maxTimeSeconds);
                    return;
                }
                
                const timerElement = document.getElementById(`timer-${userId}`);
                if (timerElement) {
                    timerElement.textContent = this.formatTime(totalTime);
                }
            }
        });
    },

    formatTime(seconds) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    },

    updateSingleUserRow(userId) {
        const user = this.users.find(u => u.id == userId);
        if (!user) return;

        const timer = this.timers.get(userId) || { 
            totalTime: 0, 
            isRunning: false, 
            isPaused: false, 
            startedBy: null,
            startTime: null 
        };

        // Find the specific row for this user
        const tbody = document.getElementById('users-table-body');
        if (!tbody) return;

        const rows = tbody.querySelectorAll('tr');
        let targetRow = null;

        // Find the row that contains this user
        rows.forEach(row => {
            const userNameElement = row.querySelector('span.text-white.font-medium');
            if (userNameElement && userNameElement.textContent === user.habbo_username) {
                targetRow = row;
            }
        });

        if (targetRow) {
            // Update only this specific row
            targetRow.innerHTML = this.createUserRowContent(user);
        }
    },

    createUserRowContent(user) {
        const timer = this.timers.get(user.id) || { 
            totalTime: 0, 
            isRunning: false, 
            isPaused: false, 
            startedBy: null,
            startTime: null 
        };
        
        const timeDisplay = this.formatTime(timer.totalTime);
        const status = timer.isRunning ? (timer.isPaused ? 'Pausado' : 'Activo') : 'Detenido';
        const statusColor = timer.isRunning ? (timer.isPaused ? 'text-yellow-400' : 'text-green-400') : 'text-gray-400';

        return `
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
            <td class="py-4 px-4 text-gray-300">
                ${timer.startedBy || '-'}
            </td>
            <td class="py-4 px-4">
                <span class="text-white font-mono text-lg" id="timer-${user.id}">
                    ${timeDisplay}
                </span>
            </td>
            <td class="py-4 px-4">
                <span class="${statusColor} font-medium">${status}</span>
            </td>
            <td class="py-4 px-4">
                <div class="flex items-center justify-center space-x-2">
                    ${this.createActionButtons(user.id, timer)}
                </div>
            </td>
        `;
    }
};

// Initialize event listeners
function initializeEventListeners() {
    const body = document.body;

    // Use event delegation for better performance
    body.addEventListener('click', (e) => {
        const target = e.target.closest('[data-action]');
        if (target) {
            const action = target.dataset.action;
            switch (action) {
                case 'logout':
                    if (AuthManager.logout) {
                        AuthManager.logout();
                    } else {
                        // Fallback logout
                        window.location.href = '../api/auth.php?action=logout';
                    }
                    break;
                case 'switch-section':
                    const section = target.getAttribute('data-section');
                    if (section) switchSection(section);
                    break;
            }
            return;
        }

        // Check for sidebar items with data-section attribute
        const sidebarItem = e.target.closest('.sidebar-item[data-section]');
        if (sidebarItem) {
            e.preventDefault();
            const section = sidebarItem.getAttribute('data-section');
            if (section) {
                switchSection(section);
            }
        }
    }, { passive: false });

    // Optimized smooth scrolling
    body.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href^="#"]');
        if (anchor) {
            e.preventDefault();
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }
    }, { passive: false });
}

// DOM Ready Handler
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing app...');

    // Make UserManager and TimerConfigManager globally accessible
    window.UserManager = UserManager;
    window.TimerConfigManager = TimerConfigManager;

    // Initialize all managers in sequence
    setTimeout(() => {
        try {
            AuthManager.initialize();
            console.log('AuthManager initialized');
            
            SidebarManager.initialize();
            console.log('SidebarManager initialized');
            
            ContentEditor.initialize();
            console.log('ContentEditor initialized');
            
            // Don't initialize UserManager here, do it when section is accessed
            
            initializeEventListeners();
            console.log('Event listeners initialized');
        } catch (error) {
            console.error('Initialization error:', error);
        }
    }, 100);
});

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}