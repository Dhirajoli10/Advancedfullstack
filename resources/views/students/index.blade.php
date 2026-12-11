@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Students</h1>
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
    </div>

    <div class="mb-3">
        <label for="student-search" class="form-label">Search Students</label>
        <input type="search" id="student-search" class="form-control"
               data-data-url="{{ route('students.data') }}"
               data-resource-url="{{ url('/students') }}"
               placeholder="Search students..." maxlength="255">
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Date of birth</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>

    <div id="student-pagination" class="d-flex align-items-center gap-3">
        <button type="button" id="student-previous" class="btn btn-outline-secondary" disabled>
            Previous
        </button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn btn-outline-secondary" disabled>
            Next
        </button>
    </div>
@endsection

@push('scripts')
    <script>
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentDataUrl = studentSearch.dataset.dataUrl;
        const studentResourceUrl = studentSearch.dataset.resourceUrl;
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function createStudentCell(row, value) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';
            row.append(cell);

            return cell;
        }

        function buildStudentMessage(message) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 6;
            cell.className = 'text-center text-muted';
            cell.textContent = message;
            row.append(cell);

            return row;
        }

        function renderStudents(data) {
            const rows = document.createDocumentFragment();

            if (data.students.length === 0) {
                rows.append(buildStudentMessage('No students found.'));

                return rows;
            }

            data.students.forEach(student => {
                const row = document.createElement('tr');
                const resourceUrl = `${studentResourceUrl}/${encodeURIComponent(student.id)}`;

                createStudentCell(row, student.id);
                createStudentCell(row, student.name);
                createStudentCell(row, student.email);
                createStudentCell(row, student.phone);
                createStudentCell(row, student.date_of_birth);

                const actionsCell = document.createElement('td');
                actionsCell.className = 'text-end';

                const viewLink = document.createElement('a');
                viewLink.href = resourceUrl;
                viewLink.className = 'btn btn-sm btn-info';
                viewLink.textContent = 'View';
                actionsCell.append(viewLink);

                const editLink = document.createElement('a');
                editLink.href = `${resourceUrl}/edit`;
                editLink.className = 'btn btn-sm btn-warning ms-1';
                editLink.textContent = 'Edit';
                actionsCell.append(editLink);

                const deleteForm = document.createElement('form');
                deleteForm.action = resourceUrl;
                deleteForm.method = 'POST';
                deleteForm.className = 'd-inline ms-1';
                deleteForm.addEventListener('submit', event => {
                    if (!confirm('Delete this student?')) {
                        event.preventDefault();
                    }
                });

                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = document.querySelector('meta[name="csrf-token"]').content;

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                const deleteButton = document.createElement('button');
                deleteButton.type = 'submit';
                deleteButton.className = 'btn btn-sm btn-danger';
                deleteButton.textContent = 'Delete';

                deleteForm.append(csrfInput, methodInput, deleteButton);
                actionsCell.append(deleteForm);
                row.append(actionsCell);
                rows.append(row);
            });

            return rows;
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage <= 1;
            document.querySelector('#student-next').disabled = currentPage >= lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;
            const params = new URLSearchParams({ page: String(page) });
            const search = studentSearch.value.trim();

            if (search !== '') {
                params.set('search', search);
            }

            try {
                const response = await fetch(`${studentDataUrl}?${params.toString()}`, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}.`);
                }

                const data = await response.json();

                if (!Array.isArray(data.students)
                    || !Number.isInteger(data.current_page)
                    || !Number.isInteger(data.last_page)) {
                    throw new Error('The student data response was invalid.');
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                studentTableBody.replaceChildren(renderStudents(data));
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to load students.', error);
                studentTableBody.replaceChildren(buildStudentMessage('Unable to load students. Please try again.'));
            } finally {
                if (studentController === controller) {
                    studentController = null;
                }
            }
        }

        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearch.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);

            if (studentController) {
                studentController.abort();
            }

            currentStudentPage = 1;
            lastStudentPage = 1;
            updateStudentPagination(currentStudentPage, lastStudentPage);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));
    </script>
@endpush
