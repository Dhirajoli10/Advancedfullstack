@extends('layouts.app')
@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">Browse and manage available training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}"
           class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-700">+ Add Course</a>
    </div>

    <div class="mt-6">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search"
               class="w-full max-w-lg rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none"
               data-search-url="{{ route('courses.search') }}"
               data-resource-url="{{ url('/courses') }}"
               placeholder="Search by course name..." maxlength="255">
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px]">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">#</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Name</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Duration</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Fee</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Difficulty</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-600">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-200">
                @forelse ($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                        <td class="px-4 py-3 text-sm font-medium whitespace-nowrap text-gray-900">{{ $course->name }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ $course->duration }} wks</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap text-gray-700">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('courses.show', $course) }}"
                               class="rounded-md border border-gray-300 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                            @can('manage-course', $course)
                                <a href="{{ route('courses.edit', $course) }}"
                                   class="ml-1 rounded-md bg-blue-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-blue-700">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="ml-1 inline"
                                      onsubmit="return confirm('Delete this course?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">No courses found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="course-pagination" class="mt-4">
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
            cell.className = 'px-4 py-3 text-sm whitespace-nowrap text-gray-700';
            cell.textContent = value ?? '';
            row.append(cell);

            return cell;
        }

        function buildTableRow(course) {
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50';
            const resourceUrl = `${courseResourceUrl}/${encodeURIComponent(course.id)}`;

            createCourseCell(row, course.id);
            createCourseCell(row, course.name);
            createCourseCell(row, `${course.duration} wks`);
            createCourseCell(row, Number(course.fee).toFixed(2));
            createCourseCell(row, course.difficulty);

            const statusCell = document.createElement('td');
            statusCell.className = 'px-4 py-3';
            const statusBadge = document.createElement('span');
            statusBadge.className = `rounded-full px-2.5 py-1 text-xs font-medium ${course.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'}`;
            statusBadge.textContent = course.is_active ? 'Active' : 'Inactive';
            statusCell.append(statusBadge);
            row.append(statusCell);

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
            deleteButton.className = 'cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700';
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
            cell.className = 'px-4 py-8 text-center text-sm text-gray-500';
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
