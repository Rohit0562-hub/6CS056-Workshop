<x-layouts.app title="Courses">
    <div class="list-toolbar">
        <h1>Courses</h1>
        <a href="{{ route('courses.create') }}" class="btn">Create Course</a>
    </div>

    <div class="search-controls">
        <label for="course-search">Search courses</label>
        <input class="search-input" type="search" id="course-search" name="search" placeholder="Search by course name">
        <button type="button" id="search-button" class="btn">Search</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @include('course.partials.results', ['courses' => $courses])
        </tbody>
    </table>

</x-layouts.app>
