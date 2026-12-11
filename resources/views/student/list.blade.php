<x-layouts.app title="Students">
    <div class="list-toolbar">
        <h1>Students</h1>
        <a href="{{ route('students.create') }}" class="btn">Create Student</a>
    </div>

    <div class="search-controls">
        <label for="student-search">Search students</label>
        <input class="search-input" type="search" id="student-search" name="search" placeholder="Search students...">
        <button type="button" id="search-button" class="btn">Search</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>

    <div id="student-pagination" class="pagination-controls"></div>
</x-layouts.app>
