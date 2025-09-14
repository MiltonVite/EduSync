<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduSync - Analíticas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="estilos.css">

    <link rel="stylesheet" href="analiticas_estilos.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <nav class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="toggle-sidebar" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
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
                <div class="notification-badge"><i class="fas fa-bell"
                        style="font-size: 1.2rem; color: #64748b;"></i><span class="badge">3</span></div>
                <div class="dropdown">
                    <button class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown"><i
                            class="fas fa-user-circle" style="font-size: 1.5rem; color: #64748b;"></i><span
                            class="ms-2">Director Académico</span></button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Perfil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Configuración</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="dashboard-content">
            <section class="analytics-section">
                <h2>Analíticas</h2>
                <p class="subtitle">Una vista detallada del rendimiento y progreso académico.</p>

                <div class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background-color: #E0F7FA;"><i class="fa-solid fa-percent"
                                style="color: #00838F;"></i></div>
                        <div class="kpi-info">
                            <h4>Rendimiento General</h4>
                            <p>85.6%</p>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background-color: #E8F5E9;"><i class="fa-solid fa-arrow-trend-up"
                                style="color: #2E7D32;"></i></div>
                        <div class="kpi-info">
                            <h4>Tasa de Retención</h4>
                            <p>97.2%</p>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background-color: #FFF3E0;"><i class="fa-solid fa-user-check"
                                style="color: #EF6C00;"></i></div>
                        <div class="kpi-info">
                            <h4>Compromiso Docente</h4>
                            <p>91.5%</p>
                        </div>
                    </div>
                    <div class="kpi-card">
                        <div class="kpi-icon" style="background-color: #F3E5F5;"><i
                                class="fa-solid fa-hand-holding-heart" style="color: #6A1B9A;"></i></div>
                        <div class="kpi-info">
                            <h4>Satisfacción Estudiantil</h4>
                            <p>4.8 / 5.0</p>
                        </div>
                    </div>
                </div>

                <div class="charts-grid">
                    <div class="chart-card">
                        <h3>Rendimiento por Asignatura</h3><canvas id="performanceChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Tendencia de Asistencia (Últimos 6 meses)</h3><canvas id="attendanceChart"></canvas>
                    </div>
                    <div class="chart-card small-chart">
                        <h3>Distribución de Calificaciones</h3><canvas id="gradesChart"></canvas>
                    </div>
                    <div class="chart-card table-card">
                        <h3>Docentes con Mayor Actividad</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Docente</th>
                                    <th>Asignatura</th>
                                    <th>Actividades</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Maria González</td>
                                    <td>Matemáticas</td>
                                    <td>125</td>
                                </tr>
                                <tr>
                                    <td>Juan Pérez</td>
                                    <td>Ciencias</td>
                                    <td>112</td>
                                </tr>
                                <tr>
                                    <td>Ana Rodriguez</td>
                                    <td>Historia</td>
                                    <td>98</td>
                                </tr>
                                <tr>
                                    <td>Carlos Sánchez</td>
                                    <td>Literatura</td>
                                    <td>95</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="ai-assistant" onclick="openAIAssistant()"><i class="fas fa-robot"></i></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js.js"></script>
    <script src="analiticas_charts.js"></script>
</body>

</html>