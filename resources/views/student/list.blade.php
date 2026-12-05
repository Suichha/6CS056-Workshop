
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

    <h1>Student List</h1>

    <a href="{{ url('/students/create') }}">Add New Student</a>

    <br><br>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>
                    <a href="{{ url('/students/'.$student->id) }}">View</a> |

<a href="{{ url('/students/'.$student->id.'/edit') }}">Edit</a> |

<form action="{{ url('/students/'.$student->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Are you sure you want to delete this student?')">
        Delete
    </button>
</form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        @endforelse
    </table>

</body>
</html>
