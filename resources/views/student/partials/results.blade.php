@forelse($students as $student)
    <tr>
        <td>{{ $student->id }}</td>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->phone }}</td>
        <td>{{ $student->date_of_birth }}</td>

        <td>
            <a href="{{ route('students.show', $student) }}">View</a>
            <a href="{{ route('students.edit', $student) }}">Edit</a>

            <x-delete-form :action="route('students.destroy', $student)" />
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6">No students found.</td>
    </tr>
@endforelse