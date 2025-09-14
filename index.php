<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSync - Portal Educativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <nav class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="toggle-sidebar" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <div class="search-container">
                <i class="fas fa-search"></i>
                <input type="text" class="search-input" placeholder="¿Qué deseas buscar hoy?">
            </div>

            <div class="user-menu">
                <select class="form-select" style="width: auto;">
                    <option>2025</option>
                    <option>2024</option>
                </select>

                <div class="notification-badge">
                    <i class="fas fa-bell" style="font-size: 1.2rem; color: #64748b;"></i>
                    <span class="badge">3</span>
                </div>

                <div class="dropdown">
                    <button class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle" style="font-size: 1.5rem; color: #64748b;"></i>
                        <span class="ms-2">Director Académico</span>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="dashboard-content">
            <div class="page-header">
                <h1 class="page-title">Dashboard Académico</h1>
                <p class="text-muted">Bienvenido al sistema de gestión educativa EduSync</p>
            </div>

            <div class="quick-actions">
                <a href="#" class="quick-action-btn"><i class="fas fa-plus"></i><span>Nueva Matrícula</span></a>
                <a href="#" class="quick-action-btn"><i class="fas fa-calendar-plus"></i><span>Programar Clase</span></a>
                <a href="#" class="quick-action-btn"><i class="fas fa-file-upload"></i><span>Subir Material</span></a>
                <a href="#" class="quick-action-btn"><i class="fas fa-chart-line"></i><span>Ver Reportes</span></a>
            </div>

            <div class="stats-cards">
                <div class="stat-card">
                    <div class="icon" style="background: var(--success-color);"><i class="fas fa-user-graduate"></i></div>
                    <h3 class="number">1,247</h3>
                    <p class="label">Estudiantes Activos</p>
                </div>
                <div class="stat-card">
                    <div class="icon" style="background: var(--accent-color);"><i class="fas fa-chalkboard-teacher"></i></div>
                    <h3 class="number">89</h3>
                    <p class="label">Docentes</p>
                </div>
                <div class="stat-card">
                    <div class="icon" style="background: var(--warning-color);"><i class="fas fa-book"></i></div>
                    <h3 class="number">156</h3>
                    <p class="label">Cursos Activos</p>
                </div>
                <div class="stat-card">
                    <div class="icon" style="background: var(--danger-color);"><i class="fas fa-calendar-check"></i></div>
                    <h3 class="number">94.2%</h3>
                    <p class="label">Asistencia Promedio</p>
                </div>
            </div>

            <div class="dashboard-grid">
                <div>
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Actividades Recientes</h5>
                            <a href="#" class="btn btn-sm btn-outline-primary">Ver Todo</a>
                        </div>
                        <div class="card-body">
                            <div class="activity-item">
                                <div class="activity-avatar">DA</div>
                                <div class="activity-content flex-grow-1">
                                    <h6>¿Qué estás pensando, Director Académico?</h6>
                                    <div class="mt-2">
                                        <textarea class="form-control" rows="2" placeholder="Comparte una actualización con la comunidad educativa..."></textarea>
                                        <div class="mt-2">
                                            <button class="btn btn-primary btn-sm"><i class="fas fa-paper-plane me-1"></i>Publicar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: var(--success-color);">MG</div>
                                <div class="activity-content flex-grow-1">
                                    <h6>María González - Docente de Matemáticas</h6>
                                    <p>Subió nuevo material didáctico para el curso de Álgebra Básica</p>
                                    <div class="activity-time">Hace 2 horas</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: var(--accent-color);">JR</div>
                                <div class="activity-content flex-grow-1">
                                    <h6>Juan Rodríguez - Coordinador Académico</h6>
                                    <p>Programó reunión de padres de familia para el próximo viernes</p>
                                    <div class="activity-time">Hace 4 horas</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: var(--warning-color);">LS</div>
                                <div class="activity-content flex-grow-1">
                                    <h6>Laura Silva - Psicóloga Educativa</h6>
                                    <p>Completó evaluación psicopedagógica de estudiantes de 3er grado</p>
                                    <div class="activity-time">Hace 6 horas</div>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-avatar" style="background: var(--danger-color);">AI</div>
                                <div class="activity-content flex-grow-1">
                                    <h6>Asistente IA EduSync</h6>
                                    <p>Generó reporte automático de rendimiento académico del mes</p>
                                    <div class="activity-time">Hace 8 horas</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Agenda de Hoy</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Hora</th>
                                            <th>Actividad</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>08:00</td>
                                            <td>Reunión Directiva</td>
                                        </tr>
                                        <tr>
                                            <td>10:30</td>
                                            <td>Supervisión Clases</td>
                                        </tr>
                                        <tr>
                                            <td>14:00</td>
                                            <td>Entrevista Padres</td>
                                        </tr>
                                        <tr>
                                            <td>16:00</td>
                                            <td>Capacitación Docente</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <small class="text-muted">Sin eventos adicionales. <a href="#" class="text-primary">Ver planificador completo</a></small>
                            </div>
                        </div>
                    </div>
                    <div class="birthday-card">
                        <h5 class="mb-3"><i class="fas fa-birthday-cake me-2"></i>¡Feliz Cumpleaños! 🎉</h5>
                        <p class="mb-3">Un saludo especial a los miembros de nuestro equipo educativo.</p>
                        <div class="birthday-grid">
                            <div class="birthday-item">
                                <h6 class="mb-1">Cumpleaños de Ayer</h6><small>Prof. Ana García</small><br><small class="badge bg-light text-dark">Docente | 34 años</small>
                            </div>
                            <div class="birthday-item">
                                <h6 class="mb-1">Cumpleaños de Hoy</h6><small>Carlos Mendoza</small><br><small class="badge bg-warning text-dark">Estudiante | 16 años</small>
                            </div>
                            <div class="birthday-item">
                                <h6 class="mb-1">Cumpleaños de Mañana</h6><small>Dra. Patricia López</small><br><small class="badge bg-info text-dark">Directora | 45 años</small>
                            </div>
                        </div>
                        <div class="mt-3 text-center"><button class="btn btn-light btn-sm"><i class="fas fa-heart me-1"></i>Enviar Felicitaciones</button></div>
                    </div>
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-brain me-2"></i>Insights de IA</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info"><i class="fas fa-lightbulb me-2"></i><strong>Recomendación:</strong> El rendimiento en matemáticas ha mejorado un 15% este mes. Considera replicar la metodología en otras materias.</div>
                            <div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i><strong>Alerta:</strong> 12 estudiantes muestran patrones de ausentismo. Se recomienda intervención temprana.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ai-assistant" onclick="openAIAssistant()"><i class="fas fa-robot"></i></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js.js"></script>
</body>

</html>