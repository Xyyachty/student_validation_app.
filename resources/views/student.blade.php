<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Students</title>
 
</head>
<body>
    <h1>Students</h1>

    @error('name')
        <div>{{ $message }}</div>
    @enderror

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('students.store') }}" novalidate>
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}">

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}">

        <label for="age">Age</label>
        <input id="age" name="age" type="number" min="1" max="120" value="{{ old('age') }}">

        <button type="submit">Save</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->created_at }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No students yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
