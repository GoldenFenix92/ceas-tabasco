@extends('layouts.app')

@section('title', 'Gestión de Usuarios')
@section('page-title', 'Gestión de Usuarios')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-i18n="users.userList">Lista de Usuarios</h5>
            <span class="badge bg-primary"><span data-i18n="users.totalUsers">Total</span>: {{ $users->total() }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th data-i18n="common.name">Nombre</th>
                            <th data-i18n="common.email">Correo Electrónico</th>
                            <th data-i18n="common.status">Estado</th>
                            <th>Nivel</th>
                            <th data-i18n="table.date">Fecha de Registro</th>
                            <th data-i18n="common.actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->enabled)
                                        <span class="badge bg-success" data-i18n="status.enabled">Habilitado</span>
                                    @else
                                        <span class="badge bg-warning" data-i18n="status.disabled">Deshabilitado</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">Nivel {{ $user->role_level }}</span>
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($user->email !== 'admin@submsap.com')
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-primary"
                                                onclick="openPermissionsModal({{ $user->id }})" title="Permisos">
                                                <i class="bi bi-shield-lock"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm btn-secondary"
                                                onclick="openEditUserModal({{ json_encode($user) }})" title="Editar Usuario">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <button type="button" class="btn btn-sm btn-info text-white"
                                                onclick="openAuditLogs({{ $user->id }})" title="Historial">
                                                <i class="bi bi-clock-history"></i>
                                            </button>

                                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline">
                                                @csrf
                                                @if($user->enabled)
                                                    <button type="submit" class="btn btn-sm btn-warning"
                                                        onclick="return confirm('¿Estás seguro de deshabilitar este usuario?')"
                                                        title="Deshabilitar">
                                                        <i class="bi bi-pause-circle"></i>
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-sm btn-success" title="Habilitar">
                                                        <i class="bi bi-play-circle"></i>
                                                    </button>
                                                @endif
                                            </form>

                                            @if(Auth::user()->email === 'admin@submsap.com')
                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#resetPasswordModal{{ $user->id }}" title="Resetear Contraseña">
                                                    <i class="bi bi-key"></i>
                                                </button>
                                            @endif

                                            @if(auth()->user()->role_level >= 5)
                                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('¿Estás seguro de eliminar este usuario permanentemente? Esta acción no se puede deshacer.')"
                                                        title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" class="btn btn-sm btn-secondary" disabled
                                                    title="Solo Super Admin puede eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-info">Administrador</span>
                                    @endif
                                </td>
                            </tr>

                            {{-- Reset Password Modal --}}
                            @if(Auth::user()->email === 'admin@submsap.com' && $user->email !== 'admin@submsap.com')
                                <div class="modal fade" id="resetPasswordModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Resetear Contraseña</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>¿Estás seguro de resetear la contraseña de <strong>{{ $user->name }}</strong>?
                                                </p>
                                                <div class="alert alert-warning">
                                                    <i class="bi bi-exclamation-triangle"></i>
                                                    La contraseña se cambiará a: <strong>CEAS.DOMCCA</strong>
                                                </div>
                                                <p class="text-muted">El usuario podrá iniciar sesión con esta contraseña y
                                                    cambiarla desde su perfil.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancelar</button>
                                                <form action="{{ route('admin.users.reset-password', $user) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-warning">Resetear Contraseña</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" class="text-center" data-i18n="table.noData">No hay usuarios registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-secondary" data-i18n="users.enabledUsers">Usuarios Habilitados</h6>
                    <h3 class="mb-0">{{ $users->where('enabled', true)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-secondary" data-i18n="users.disabledUsers">Usuarios Deshabilitados</h6>
                    <h3 class="mb-0">{{ $users->where('enabled', false)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-secondary" data-i18n="users.totalUsers">Total de Usuarios</h6>
                    <h3 class="mb-0">{{ $users->total() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions Management Modal -->
    <div class="modal fade" id="permissionsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Gestionar Permisos de Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="permissionsLoadingState">
                        <div class="text-center py-4">
                            <div class="spinner-border" role="status">
                                <span class="visually-hidden">Cargando...</span>
                            </div>
                        </div>
                    </div>
                    <div id="permissionsContent" style="display: none;">
                        <div class="mb-4">
                            <h6 class="text-muted" id="userName"></h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="form-label">Rol Predefinido</label>
                                    <select class="form-control" id="userRole">
                                        <option value="">Sin rol predefinido</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Acciones Rápidas</label>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-outline-info btn-sm flex-fill"
                                            onclick="applyBulkAction('view')">
                                            <i class="bi bi-eye"></i> Solo Ver
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-sm flex-fill"
                                            onclick="applyBulkAction('edit')">
                                            <i class="bi bi-pencil"></i> Editar
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-sm flex-fill"
                                            onclick="applyBulkAction('delete')">
                                            <i class="bi bi-trash"></i> Todo
                                        </button>
                                    </div>
                                    <input type="hidden" id="userLevel" value="1">
                                </div>

                            </div>
                        </div>
                        <hr>
                        <h6>Permisos Específicos</h6>
                        <div id="permissionsContainer"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="savePermissions">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>



    <script>
        let currentUserId = null;
        let userPermissionsData = null;

        function openPermissionsModal(userId) {
            currentUserId = userId;
            const modal = new bootstrap.Modal(document.getElementById('permissionsModal'));
            modal.show();

            // Show loading state
            document.getElementById('permissionsLoadingState').style.display = 'block';
            document.getElementById('permissionsContent').style.display = 'none';

            // Fetch user permissions
            fetch(`/admin/users/${userId}/permissions`)
                .then(response => response.json())
                .then(data => {
                    userPermissionsData = data;
                    renderPermissions(data);
                    document.getElementById('permissionsLoadingState').style.display = 'none';
                    document.getElementById('permissionsContent').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cargar los permisos');
                });
        }

        function applyBulkAction(action) {
            const checkboxes = document.querySelectorAll('.permission-checkbox input[type="checkbox"]');

            checkboxes.forEach(cb => {
                const label = document.querySelector(`label[for="${cb.id}"]`).textContent.toLowerCase();
                const permName = cb.id.toLowerCase(); // permission_ID usually, but we need the slug or name

                // Since we don't have the slug in the ID, we rely on the label text or we need to store the slug in a data attribute.
                // Let's update renderPermissions to add data-slug to the checkbox first.
            });
        }

        function renderPermissions(data) {
            document.getElementById('userName').textContent = `Usuario: ${data.user.name} (${data.user.email})`;
            document.getElementById('userLevel').value = data.user.role_level;

            // Populate roles dropdown
            const roleSelect = document.getElementById('userRole');
            roleSelect.innerHTML = '<option value="">Sin rol predefinido</option>';
            data.roles.forEach(role => {
                const option = document.createElement('option');
                option.value = role.id;
                option.textContent = `${role.name}`; // Removed (Nivel X) to clean UI
                option.dataset.rolePermissions = JSON.stringify(role.permissions || []);
                option.dataset.roleLevel = role.level;
                if (data.user.role && data.user.role.id === role.id) {
                    option.selected = true;
                }
                roleSelect.appendChild(option);
            });

            // Add event listener for role change
            roleSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];

                // Auto-select Level
                if (selectedOption.dataset.roleLevel) {
                    document.getElementById('userLevel').value = selectedOption.dataset.roleLevel;
                }

                // Auto-check Permissions
                if (selectedOption.value && selectedOption.dataset.rolePermissions) {
                    // Uncheck all first
                    document.querySelectorAll('.permission-checkbox input').forEach(cb => cb.checked = false);

                    const rolePermissions = JSON.parse(selectedOption.dataset.rolePermissions);
                    rolePermissions.forEach(permId => {
                        const checkbox = document.getElementById(`permission_${permId}`);
                        if (checkbox) {
                            checkbox.checked = true;
                        }
                    });
                }
            });

            // Render permissions by module
            const container = document.getElementById('permissionsContainer');
            container.innerHTML = '';

            for (const [module, permissions] of Object.entries(data.permissions)) {
                const moduleDiv = document.createElement('div');
                moduleDiv.className = 'permission-module';

                const moduleTitle = document.createElement('h6');
                moduleTitle.textContent = getModuleName(module);
                moduleDiv.appendChild(moduleTitle);

                permissions.forEach(permission => {
                    const checkDiv = document.createElement('div');
                    checkDiv.className = 'permission-checkbox form-check';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.className = 'form-check-input';
                    checkbox.id = `permission_${permission.id}`;
                    checkbox.value = permission.id;
                    checkbox.dataset.slug = permission.name; // Store slug for bulk actions
                    checkbox.checked = data.user_permissions.includes(permission.id);

                    const label = document.createElement('label');
                    label.className = 'form-check-label';
                    label.htmlFor = `permission_${permission.id}`;
                    label.textContent = permission.display_name;
                    if (permission.description) {
                        label.title = permission.description;
                    }

                    checkDiv.appendChild(checkbox);
                    checkDiv.appendChild(label);
                    moduleDiv.appendChild(checkDiv);
                });

                container.appendChild(moduleDiv);
            }
        }

        // Updated Bulk Action Function
        function applyBulkAction(action) {
            const checkboxes = document.querySelectorAll('.permission-checkbox input[type="checkbox"]');

            checkboxes.forEach(cb => {
                const slug = cb.dataset.slug || '';
                let shouldCheck = false;

                if (action === 'delete') {
                    // Check everything
                    shouldCheck = true;
                } else if (action === 'edit') {
                    // Check view, create, edit, update, but NOT delete
                    if (!slug.includes('delete') && !slug.includes('destroy') && !slug.includes('remove')) {
                        shouldCheck = true;
                    }
                } else if (action === 'view') {
                    // Check only view, show, index, read
                    if (slug.includes('view') || slug.includes('show') || slug.includes('index') || slug.includes('read')) {
                        shouldCheck = true;
                    }
                }

                // If action is delete (all), we check everything.
                // If action is edit, we uncheck delete permissions if they were checked? 
                // Or do we just ADD permissions? The user said "check and uncheck".

                // Let's implement strict sets:
                if (action === 'view') {
                    // Uncheck everything first? No, maybe just ensure view is checked and others unchecked?
                    // "Solo Ver" implies ONLY view.
                    if (slug.includes('view') || slug.includes('show') || slug.includes('index') || slug.includes('read')) {
                        cb.checked = true;
                    } else {
                        cb.checked = false;
                    }
                } else if (action === 'edit') {
                    // "Editar" implies View + Edit/Create, but NO Delete.
                    if (slug.includes('delete') || slug.includes('destroy') || slug.includes('remove')) {
                        cb.checked = false;
                    } else {
                        cb.checked = true;
                    }
                } else if (action === 'delete') {
                    // "Todo" implies everything.
                    cb.checked = true;
                }
            });
        }




        function getModuleName(module) {
            const names = {
                'admin': 'Administración',
                'documents': 'Documentos',
                'combustible': 'Combustible',
                'reports': 'Reportes'
            };
            return names[module] || module;
        }

        document.getElementById('savePermissions').addEventListener('click', function () {
            const selectedPermissions = Array.from(document.querySelectorAll('.permission-checkbox input:checked'))
                .map(cb => parseInt(cb.value));

            const level = parseInt(document.getElementById('userLevel').value);
            const roleId = document.getElementById('userRole').value || null;

            // Update level first
            fetch(`/admin/users/${currentUserId}/level`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ level, role_id: roleId })
            })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        alert(data.message);
                        return;
                    }

                    // Then update permissions
                    return fetch(`/admin/users/${currentUserId}/permissions`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ permissions: selectedPermissions })
                    });
                })
                .then(response => response ? response.json() : null)
                .then(data => {
                    if (data && data.success) {
                        alert('Permisos actualizados exitosamente');
                        bootstrap.Modal.getInstance(document.getElementById('permissionsModal')).hide();
                        location.reload();
                    } else if (data) {
                        alert(data.message || 'Error al act actualizar permisos');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al guardar los permisos');
                });
        });
        function openAuditLogs(userId) {
            const modal = new bootstrap.Modal(document.getElementById('auditLogsModal'));
            modal.show();

            document.getElementById('auditLogsLoading').style.display = 'block';
            document.getElementById('auditLogsContent').style.display = 'none';
            document.getElementById('auditLogsTableBody').innerHTML = '';

            fetch(`/admin/users/${userId}/audit-logs`)
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('auditLogsTableBody');
                    tbody.innerHTML = '';

                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="4" class="text-center">No hay actividad registrada</td></tr>';
                    } else {
                        data.forEach(log => {
                            const row = document.createElement('tr');
                            // Parse details if it's a JSON string, or display as is
                            let detailsStr = log.details;
                            try {
                                const detailsObj = JSON.parse(log.details);
                                // Format nicely if possible
                                if (log.action === 'UPDATE_PERMISSIONS') {
                                    detailsStr = `Permisos: ${detailsObj.permissions_count}`;
                                } else if (log.action === 'UPDATE_LEVEL') {
                                    detailsStr = `Nivel: ${detailsObj.level}`;
                                } else if (log.action === 'ENABLE_USER' || log.action === 'DISABLE_USER') {
                                    detailsStr = `Estado: ${detailsObj.status}`;
                                } else if (log.action === 'DELETE_USER') {
                                    detailsStr = `Usuario eliminado: ${detailsObj.email}`;
                                } else {
                                    detailsStr = JSON.stringify(detailsObj);
                                }
                            } catch (e) { }

                            row.innerHTML = `
                                            <td>${log.created_at}</td>
                                            <td>${log.action}</td>
                                            <td>${log.actor}</td>
                                            <td><small>${detailsStr}</small></td>
                                        `;
                            tbody.appendChild(row);
                        });
                    }

                    document.getElementById('auditLogsLoading').style.display = 'none';
                    document.getElementById('auditLogsContent').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('auditLogsLoading').innerHTML = '<p class="text-danger">Error al cargar el historial</p>';
                });
        }
    </script>
    <!-- Audit Logs Modal -->
    <div class="modal fade" id="auditLogsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Historial de Actividad</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="auditLogsLoading" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                    </div>
                    <div id="auditLogsContent" style="display: none;">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Acción</th>
                                        <th>Realizado por</th>
                                        <th>Detalles</th>
                                    </tr>
                                </thead>
                                <tbody id="auditLogsTableBody"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label" data-i18n="common.name">Nombre</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label" data-i18n="common.email">Correo Electrónico</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_categoria" class="form-label" data-i18n="auth.category">Categoría</label>
                            <input type="text" class="form-control" id="edit_categoria" name="categoria"
                                style="text-transform: uppercase;">
                        </div>
                        <div class="mb-3">
                            <label for="edit_funciones" class="form-label" data-i18n="auth.jobFunctions">Funciones
                                Laborales</label>
                            <textarea class="form-control" id="edit_funciones" name="funciones" rows="3"
                                style="text-transform: uppercase;"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditUserModal(user) {
            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            const form = document.getElementById('editUserForm');

            form.action = `/admin/users/${user.id}/update`;
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_email').value = user.email;
            document.getElementById('edit_categoria').value = user.categoria || '';
            document.getElementById('edit_funciones').value = user.funciones || '';

            modal.show();
        }
    </script>
@endsection