<?php
require_once __DIR__ . '/service_backend/Database/doven.php';
require_once __DIR__ . '/service_backend/Database/config.php';
require_once __DIR__ . '/service_backend/Controller/crud.php';
require_once __DIR__ . '/service_backend/Controller/crud_quejas.php';
require_once __DIR__ . '/service_backend/models/Users.php';
require_once __DIR__ . '/service_backend/models/Quejas.php';

$Conn = new DatabaseConnection();
$db = $Conn->getConnection();
$crud_users = new Crud($db);
$crud_Quejas = new QuejaDAO($db);
$QuejasAll = $crud_Quejas->GetAll_Quejas();

$total_quejas = count($QuejasAll);
$quejas_pendientes = count(array_filter($QuejasAll, fn ($q) => $q['estado'] === 'Pendiente'));
$quejas_resueltas = count(array_filter($QuejasAll, fn ($q) => $q['estado'] === 'Resuelto'));
$quejas_en_proceso = count(array_filter($QuejasAll, fn ($q) => $q['estado'] === 'En Proceso'));

function getEstadoBadge($estado)
{
    $badges = [
        'Pendiente' => 'badge-warning',
        'En Proceso' => 'badge-info',
        'Resuelto' => 'badge-success',
        'Cerrado' => 'badge-secondary'
    ];
    return $badges[$estado] ?? 'badge-secondary';
}

function getTipoBadge($tipo)
{
    $badges = [
        'Servicio' => 'type-service',
        'Producto' => 'type-product',
        'Atención' => 'type-attention',
        'Facturación' => 'type-billing'
    ];
    return $badges[$tipo] ?? 'type-other';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <title>Dashboard - Gestión de Quejas</title>
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="./css/styles_table.css">

</head>
<body>
<div class="dashboard">
    <div class="header">
        <h1><i class="fas fa-chart-line"></i>Dashboard de Gestión</h1>
        <p>Sistema de seguimiento y gestión de quejas</p>
        <button>Crear queja</button>
        <button>Eliminar queja</button>
    </div>

    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
            </div>
            <div class="stat-number"><?= $total_quejas ?></div>
            <div class="stat-label">Total de Quejas</div>
        </div>

        <div class="stat-card pending">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="stat-number"><?= $quejas_pendientes ?></div>
            <div class="stat-label">Pendientes</div>
        </div>

        <div class="stat-card processing">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-cog"></i>
                </div>
            </div>
            <div class="stat-number"><?= $quejas_en_proceso ?></div>
            <div class="stat-label">En Proceso</div>
        </div>

        <div class="stat-card resolved">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="stat-number"><?= $quejas_resueltas ?></div>
            <div class="stat-label">Resueltas</div>
        </div>
    </div>

    <div class="main-card">
        <div class="card-header">
            <h2><i class="fas fa-table"></i>Listado de Quejas</h2>
        </div>
        
        <?php if (!empty($QuejasAll)): ?>
            <div class="filters">
                <div class="search-wrapper">
                    <i class="fas fa-search"></i>
                    <input type="text" class="filter-input" id="searchInput" placeholder="Buscar en la tabla...">
                </div>
                
                <select class="filter-select" id="estadoFilter">
                    <option value="">Todos los estados</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="En Proceso">En Proceso</option>
                    <option value="Resuelto">Resuelto</option>
                    <option value="Cerrado">Cerrado</option>
                </select>
                
                <select class="filter-select" id="tipoFilter">
                    <option value="">Todos los tipos</option>
                    <option value="Servicio">Servicio</option>
                    <option value="Producto">Producto</option>
                    <option value="Atención">Atención</option>
                    <option value="Facturación">Facturación</option>
                </select>
            </div>

            <div class="table-container">
                <table id="quejasTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tipo</th>
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($QuejasAll as $q): ?>
                            <tr class="table-row" 
                                data-estado="<?= htmlspecialchars($q['estado']) ?>" 
                                data-tipo="<?= htmlspecialchars($q['tipo']) ?>">
                                <td class="id-cell">#<?= str_pad($q['id_queja'], 4, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <span class="type-badge <?= getTipoBadge($q['tipo']) ?>">
                                        <?= htmlspecialchars($q['tipo']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" 
                                         title="<?= htmlspecialchars($q['asunto']) ?>">
                                        <?= htmlspecialchars($q['asunto']) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?= getEstadoBadge($q['estado']) ?>">
                                        <?= htmlspecialchars($q['estado']) ?>
                                    </span>
                                </td>
                                <td class="date-cell">
                                    <?= date('d/m/Y H:i', strtotime($q['fecha_creacion'])) ?>
                                </td>
                                <td class="user-cell">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <i class="fas fa-user-circle" style="color: #a0aec0;"></i>
                                        <?= htmlspecialchars($q['usuario']) ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-data">
                <i class="fas fa-inbox"></i>
                <h3>No hay quejas registradas</h3>
                <p>Cuando se registren quejas, aparecerán aquí.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Funcionalidad mínima de filtrado
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const estadoFilter = document.getElementById('estadoFilter');
    const tipoFilter = document.getElementById('tipoFilter');
    const tableRows = document.querySelectorAll('.table-row');

    function filterTable() {
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const estadoValue = estadoFilter?.value || '';
        const tipoValue = tipoFilter?.value || '';

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const estado = row.dataset.estado;
            const tipo = row.dataset.tipo;

            const matchesSearch = text.includes(searchTerm);
            const matchesEstado = !estadoValue || estado === estadoValue;
            const matchesTipo = !tipoValue || tipo === tipoValue;

            row.style.display = (matchesSearch && matchesEstado && matchesTipo) ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', filterTable);
    estadoFilter?.addEventListener('change', filterTable);
    tipoFilter?.addEventListener('change', filterTable);
});
</script>
</body>
</html>
