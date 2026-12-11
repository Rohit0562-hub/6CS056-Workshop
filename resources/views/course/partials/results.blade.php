@forelse ($courses as $course)
    <tr> 
        <td>{{ $course->id }}</td>
        <td>{{ $course->name }}</td>
        <td>{{ $course->description }}</td>
        <td>{{ $course->duration }}</td>
        <td>{{ $course->fee }}</td>
        <td>{{ $course->difficulty }}</td>
        <td>{{ $course->is_active }}</td>
        <td>
            <a href="{{ route('courses.show', $course) }}">View</a>
            <a href="{{ route('courses.edit', $course) }}">Edit</a>
            <x-delete-form :action="route('courses.destroy', $course)" />
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8">
            No Courses Found.
        </td>
    </tr>
@endforelse