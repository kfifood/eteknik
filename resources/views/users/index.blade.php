@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0 text-gray-800">User Management</h1>
                <button class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createUserModal" style="background-color:#4361ee; color:white;">
                    <i class="bi bi-plus-circle me-2"></i>Create User
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small">Search</label>
                    <div class="input-group">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search users...">
                        <button class="btn btn-outline-secondary" type="button" id="searchButton">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Items per page</label>
                    <select class="form-select" id="perPageSelect">
                        <option value="5" {{ request('per_page', 10) == 5 ? 'selected' : '' }}>5 per page</option>
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50 per page</option>
                        <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100 per page</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary" id="exportPdf">
                                <i class="bi bi-file-pdf me-1"></i>PDF
                            </button>
                            <button type="button" class="btn btn-outline-success" id="exportExcel">
                                <i class="bi bi-file-excel me-1"></i>Excel
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-dashboard">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="usersTable">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Role</th>
                                    <th>Department</th>
                                    <th>Phone</th>
                                    <th>Status</th>
                                    <th>Last Login</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="usersTableBody">
                                <!-- Data akan diisi oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div id="paginationInfo" class="text-muted"></div>
                        </div>
                        <div class="col-md-6">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-end mb-0" id="pagination">
                                    <!-- Pagination akan diisi oleh JavaScript -->
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- Show total items count -->
                    <div class="text-muted mt-2">
                        <small id="totalItemsInfo">Total: 0 users</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createUserModalLabel">Create New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createUserForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Role *</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="superadmin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="technician">Technician</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label">Department</label>
                            <input type="text" class="form-control" id="department" name="department">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">
                                Active User
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-create" style="background-color:#4361EE; color: white;">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUserForm">
                <input type="hidden" id="edit_user_id" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_username" class="form-label">Username *</label>
                            <input type="text" class="form-control" id="edit_username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="edit_password" name="password" placeholder="Leave blank to keep current password">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_full_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_role" class="form-label">Role *</label>
                            <select class="form-select" id="edit_role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="superadmin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="supervisor">Supervisor</option>
                                <option value="technician">Technician</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="edit_phone" name="phone">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_department" class="form-label">Department</label>
                            <input type="text" class="form-control" id="edit_department" name="department">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="edit_is_active" name="is_active" value="1">
                            <label class="form-check-label" for="edit_is_active">
                                Active User
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
class UserManager {
    constructor() {
        this.currentPage = 1;
        this.perPage = 10;
        this.totalUsers = 0;
        this.searchTerm = '';
        this.users = [];
        this.init();
    }

    init() {
        // Set initial perPage from PHP
        this.perPage = parseInt('{{ $perPage }}') || 10;
        $('#perPageSelect').val(this.perPage);
        
        this.bindEvents();
        this.loadUsers();
    }

    bindEvents() {
        // Search functionality
        $('#searchInput').on('input', debounce(() => {
            this.searchTerm = $('#searchInput').val();
            this.currentPage = 1;
            this.loadUsers();
        }, 300));

        $('#searchButton').on('click', () => {
            this.searchTerm = $('#searchInput').val();
            this.currentPage = 1;
            this.loadUsers();
        });

        // Per page change
        $('#perPageSelect').on('change', () => {
            this.perPage = parseInt($('#perPageSelect').val());
            this.currentPage = 1;
            this.loadUsers();
        });

        // Form submissions
        $('#createUserForm').on('submit', (e) => this.handleCreateUser(e));
        $('#editUserForm').on('submit', (e) => this.handleUpdateUser(e));

        // Export buttons
        $('#exportPdf').on('click', () => this.exportToPDF());
        $('#exportExcel').on('click', () => this.exportToExcel());

        // Modal reset
        $('#createUserModal').on('hidden.bs.modal', () => {
            $('#createUserForm')[0].reset();
        });
    }

    async loadUsers() {
        try {
            // Show loading state
            $('#usersTableBody').html(`
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Loading users...</p>
                    </td>
                </tr>
            `);

            const response = await $.ajax({
                url: '{{ route('users.data') }}',
                method: 'GET',
                data: {
                    search: this.searchTerm,
                    page: this.currentPage,
                    per_page: this.perPage
                }
            });

            this.users = response.data;
            this.totalUsers = response.total;
            this.renderTable();
            this.renderPagination();
            this.updatePaginationInfo();
        } catch (error) {
            console.error('Error loading users:', error);
            toastr.error('Failed to load users');
            $('#usersTableBody').html(`
                <tr>
                    <td colspan="9" class="text-center py-4 text-danger">
                        <i class="bi bi-exclamation-triangle fs-1 d-block mb-2"></i>
                        <span>Failed to load users. Please try again.</span>
                    </td>
                </tr>
            `);
        }
    }

    renderTable() {
        const tbody = $('#usersTableBody');
        tbody.empty();

        if (this.users.length === 0) {
            tbody.append(`
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-person-x fs-1 text-muted d-block mb-2"></i>
                        <span class="text-muted">No users found</span>
                        ${this.searchTerm ? '<br><small class="text-muted">Try adjusting your search criteria</small>' : ''}
                    </td>
                </tr>
            `);
            return;
        }

        this.users.forEach((user, index) => {
            const rowNumber = (this.currentPage - 1) * this.perPage + index + 1;
            const statusBadge = user.is_active ? 
                '<span class="badge bg-success">Active</span>' : 
                '<span class="badge bg-danger">Inactive</span>';
            
            const lastLogin = user.last_login_at ? 
                new Date(user.last_login_at).toLocaleString('id-ID') : 
                '<span class="text-muted">Never</span>';

            const roleBadge = this.getRoleBadge(user.role);

            const row = `
                <tr>
                    <td>${rowNumber}</td>
                    <td>${user.username}</td>
                    <td>${user.full_name}</td>
                    <td>${roleBadge}</td>
                    <td>${user.department || '-'}</td>
                    <td>${user.phone || '-'}</td>
                    <td>${statusBadge}</td>
                    <td>${lastLogin}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary btn-edit" data-id="${user.id}" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-outline-danger btn-delete" data-id="${user.id}" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });

        // Bind edit and delete events
        $('.btn-edit').on('click', (e) => this.handleEditUser(e));
        $('.btn-delete').on('click', (e) => this.handleDeleteUser(e));
    }

    getRoleBadge(role) {
        const badges = {
            superadmin: 'bg-danger',
            admin: 'bg-primary',
            manager: 'bg-info',
            supervisor: 'bg-warning',
            technician: 'bg-secondary'
        };
        const roleText = {
            superadmin: 'Super Admin',
            admin: 'Admin',
            manager: 'Manager',
            supervisor: 'Supervisor',
            technician: 'Technician'
        };
        return `<span class="badge ${badges[role]}">${roleText[role]}</span>`;
    }

    renderPagination() {
        const totalPages = Math.ceil(this.totalUsers / this.perPage);
        const pagination = $('#pagination');
        pagination.empty();

        if (totalPages <= 1) return;

        // Previous button
        const prevDisabled = this.currentPage === 1 ? 'disabled' : '';
        pagination.append(`
            <li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" data-page="${this.currentPage - 1}">&laquo;</a>
            </li>
        `);

        // Page numbers
        const maxVisiblePages = 5;
        let startPage = Math.max(1, this.currentPage - Math.floor(maxVisiblePages / 2));
        let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

        if (endPage - startPage + 1 < maxVisiblePages) {
            startPage = Math.max(1, endPage - maxVisiblePages + 1);
        }

        for (let i = startPage; i <= endPage; i++) {
            const active = i === this.currentPage ? 'active' : '';
            pagination.append(`
                <li class="page-item ${active}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `);
        }

        // Next button
        const nextDisabled = this.currentPage === totalPages ? 'disabled' : '';
        pagination.append(`
            <li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" data-page="${this.currentPage + 1}">&raquo;</a>
            </li>
        `);

        // Bind pagination events
        $('.page-link').on('click', (e) => {
            e.preventDefault();
            const page = parseInt($(e.target).data('page'));
            if (page && page !== this.currentPage) {
                this.currentPage = page;
                this.loadUsers();
            }
        });
    }

    updatePaginationInfo() {
        const start = (this.currentPage - 1) * this.perPage + 1;
        const end = Math.min(this.currentPage * this.perPage, this.totalUsers);
        $('#paginationInfo').text(`Showing ${start} to ${end} of ${this.totalUsers} entries`);
        $('#totalItemsInfo').text(`Total: ${this.totalUsers} users`);
    }

    async handleCreateUser(e) {
        e.preventDefault();
        
        try {
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Convert checkbox value to boolean
            formData.set('is_active', $('#is_active').is(':checked') ? '1' : '0');

            const response = await $.ajax({
                url: '{{ route('users.store') }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            $('#createUserModal').modal('hide');
            toastr.success('User created successfully');
            this.loadUsers();
        } catch (error) {
            console.error('Error creating user:', error);
            if (error.responseJSON && error.responseJSON.errors) {
                const errors = error.responseJSON.errors;
                for (const field in errors) {
                    toastr.error(errors[field][0]);
                }
            } else {
                toastr.error('Failed to create user');
            }
        }
    }

    async handleEditUser(e) {
        const userId = $(e.currentTarget).data('id');
        
        try {
            // Fetch user data from server
            const response = await $.ajax({
                url: `/users/${userId}`,
                method: 'GET'
            });

            const user = response;
            
            // Populate form
            $('#edit_user_id').val(user.id);
            $('#edit_username').val(user.username);
            $('#edit_full_name').val(user.full_name);
            $('#edit_role').val(user.role);
            $('#edit_phone').val(user.phone || '');
            $('#edit_department').val(user.department || '');
            $('#edit_is_active').prop('checked', user.is_active);
            
            $('#editUserModal').modal('show');
        } catch (error) {
            console.error('Error fetching user:', error);
            toastr.error('Failed to load user data');
        }
    }

    async handleUpdateUser(e) {
        e.preventDefault();
        
        try {
            const userId = $('#edit_user_id').val();
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            
            // Convert checkbox value to boolean
            formData.set('is_active', $('#edit_is_active').is(':checked') ? '1' : '0');

            // Remove password if empty
            if (!$('#edit_password').val()) {
                formData.delete('password');
            }

            formData.append('_method', 'PUT'); // Laravel expects this for PUT via POST

            const response = await $.ajax({
                url: `/users/${userId}`,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            
            $('#editUserModal').modal('hide');
            toastr.success('User updated successfully');
            this.loadUsers();
        } catch (error) {
            console.error('Error updating user:', error);
            if (error.responseJSON && error.responseJSON.errors) {
                const errors = error.responseJSON.errors;
                for (const field in errors) {
                    toastr.error(errors[field][0]);
                }
            } else {
                toastr.error('Failed to update user');
            }
        }
    }

    async handleDeleteUser(e) {
        const userId = $(e.currentTarget).data('id');
        const user = this.users.find(u => u.id == userId);
        
        if (user && confirm(`Are you sure you want to delete user "${user.username}"? This action cannot be undone.`)) {
            try {
                const response = await $.ajax({
                    url: `/users/${userId}`,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                
                toastr.success('User deleted successfully');
                this.loadUsers();
            } catch (error) {
                console.error('Error deleting user:', error);
                if (error.responseJSON && error.responseJSON.message) {
                    toastr.error(error.responseJSON.message);
                } else {
                    toastr.error('Failed to delete user');
                }
            }
        }
    }

    exportToPDF() {
        const table = document.getElementById('usersTable').cloneNode(true);

        // Hapus kolom terakhir (Actions)
        for (let row of table.rows) {
            row.deleteCell(row.cells.length - 1);
        }

        const win = window.open('', '', 'height=700,width=900');
        win.document.write('<html><head><title>User Data</title>');
        win.document.write('<style>table{width:100%;border-collapse:collapse;} th,td{border:1px solid #000;padding:5px;text-align:left;}</style>');
        win.document.write('</head><body>');
        win.document.write('<h3>User Management</h3>');
        win.document.write(table.outerHTML);
        win.document.write('</body></html>');
        win.document.close();
        win.print();
    }

    exportToExcel() {
        const table = document.getElementById('usersTable').cloneNode(true);

        // Hapus kolom terakhir (Actions)
        for (let row of table.rows) {
            row.deleteCell(row.cells.length - 1);
        }

        const html = `
            <html>
            <head>
                <meta charset="UTF-8">
            </head>
            <body>
                ${table.outerHTML}
            </body>
            </html>
        `;

        const blob = new Blob([html], { type: "application/vnd.ms-excel" });
        const url = URL.createObjectURL(blob);

        const a = document.createElement("a");
        a.href = url;
        a.download = "users.xls"; // Excel bisa buka langsung
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
}

// Utility function untuk debounce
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

// Initialize UserManager ketika document ready
$(document).ready(function() {
    window.userManager = new UserManager();
});
</script>

<style>
.table th {
    border-top: none;
    font-weight: 600;
    color: #4361ee;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
}

.badge {
    font-size: 0.75em;
}

#searchInput {
    border-color: #4361ee;
}

#searchInput:focus {
    box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
    border-color: #4361ee;
}

/* Pagination Styling */
.pagination .page-link {
    color: #4361ee;
    border: 1px solid #dee2e6;
}

.pagination .page-item.active .page-link {
    background-color: #4361EE;
    border-color: #4361EE;
    color: white;
}

.pagination .page-item:not(.active):not(.disabled) .page-link:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
    color: #4361ee;
}

.pagination .page-item.disabled .page-link {
    color: #6c757d;
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

/* Card styling */
.card-dashboard {
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}

.card-dashboard .card-body {
    padding: 1.5rem;
}
</style>
@endpush