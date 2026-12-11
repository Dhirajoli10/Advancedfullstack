@extends('layouts.app')
@section('title', 'Courses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">+ Add Course</a>
    </div>

    <div class="mb-3">
        <label for="course-search" class="form-label">Search Courses</label>
        <input type="search" id="course-search" class="form-control"
               data-search-url="{{ route('courses.search') }}"
               data-resource-url="{{ url('/courses') }}"
               placeholder="Search by course name..." maxlength="255">
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
            @forelse ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} wks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>
                        <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-info">View</a>
                        @can('manage-course', $course)
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this course?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">No courses found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div id="course-pagination">
        {{ $courses->links() }}
    </div>
@endsection

@push('scripts')
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const coursePagination = document.querySelector('#course-pagination');
        const courseSearchUrl = searchInput.dataset.searchUrl;
        const courseResourceUrl = searchInput.dataset.resourceUrl;
        let searchTimeout = null;
        let courseController = null;

        function createCourseCell(row, value) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';
            row.append(cell);

            return cell;
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');
            const resourceUrl = `${courseResourceUrl}/${encodeURIComponent(course.id)}`;

            createCourseCell(row, course.id);
            createCourseCell(row, course.name);
            createCourseCell(row, `${course.duration} wks`);
            createCourseCell(row, Number(course.fee).toFixed(2));
            createCourseCell(row, course.difficulty);

            const statusCell = document.createElement('td');
            const statusBadge = document.createElement('span');
            statusBadge.className = `badge ${course.is_active ? 'bg-success' : 'bg-secondary'}`;
            statusBadge.textContent = course.is_active ? 'Active' : 'Inactive';
            statusCell.append(statusBadge);
            row.append(statusCell);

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
                if (!confirm('Delete this course?')) {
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

            return row;
        }

        function buildCourseMessage(message) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');
            cell.colSpan = 7;
            cell.className = 'text-center text-muted';
            cell.textContent = message;
            row.append(cell);

            return row;
        }

        async function searchCourses(search) {
            const term = search.trim();

            if (term === '') {
                window.location.reload();

                return;
            }

            if (courseController) {
                courseController.abort();
            }

            const controller = new AbortController();
            courseController = controller;
            const params = new URLSearchParams();
            params.set('search', term);

            const query = params.toString();
            const url = query === '' ? courseSearchUrl : `${courseSearchUrl}?${query}`;

            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}.`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses)) {
                    throw new Error('The course search response was invalid.');
                }

                const rows = document.createDocumentFragment();

                if (courses.length === 0) {
                    rows.append(buildCourseMessage('No courses found.'));
                } else {
                    courses.forEach(course => rows.append(buildTableRow(course)));
                }

                courseResults.replaceChildren(rows);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Unable to search courses.', error);
                courseResults.replaceChildren(buildCourseMessage('Unable to search courses. Please try again.'));
            } finally {
                if (courseController === controller) {
                    courseController = null;
                }
            }
        }

        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            const term = searchInput.value.trim();
            coursePagination.hidden = term !== '';

            searchTimeout = setTimeout(() => searchCourses(term), 300);
        });
    </script>
@endpush
