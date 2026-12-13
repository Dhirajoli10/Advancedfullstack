@extends('layouts.app')
@section('title', 'Students')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage registered students.</p>
        </div>
        <a href="{{ route('students.create') }}"
           class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">+ Add Student</a>
    </div>

    <div class="mt-6">
        <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search"
               class="w-full max-w-lg rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
               data-data-url="{{ route('students.data') }}"
               data-resource-url="{{ url('/students') }}"
               placeholder="Search students..." maxlength="255">
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px]">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Phone</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Date of birth</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-gray-200"></tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center gap-3">
        <button type="button" id="student-previous"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50" disabled>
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
            cell.className = 'px-4 py-3 text-sm whitespace-nowrap text-gray-700';
            cell.textContent = value ?? '';
            row.append(cell);

            return cell;
        }

        function buildStudentMessage(message) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 6;
            cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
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
                row.className = 'hover:bg-gray-50';
                const resourceUrl = `${studentResourceUrl}/${encodeURIComponent(student.id)}`;

                createStudentCell(row, student.id);
                createStudentCell(row, student.name);
                createStudentCell(row, student.email);
                createStudentCell(row, student.phone);
                createStudentCell(row, student.date_of_birth);

                const actionsCell = document.createElement('td');
                actionsCell.className = 'px-4 py-3 text-right whitespace-nowrap';

                const viewLink = document.createElement('a');
                viewLink.href = resourceUrl;
                viewLink.className = 'rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100';
                viewLink.textContent = 'View';
                actionsCell.append(viewLink);

                const editLink = document.createElement('a');
                editLink.href = `${resourceUrl}/edit`;
                editLink.className = 'ml-1 rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700';
                editLink.textContent = 'Edit';
                actionsCell.append(editLink);

                const deleteForm = document.createElement('form');
                deleteForm.action = resourceUrl;
                deleteForm.method = 'POST';
                deleteForm.className = 'ml-1 inline';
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
                deleteButton.className = 'cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700';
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
