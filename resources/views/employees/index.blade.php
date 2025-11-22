<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background: #0056b3;
            color: #fff;
            text-align: left;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .btn {
            padding: 5px 12px;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #000;
        }

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
        }
    </style>
</head>

<body>

    <h1>Employee List</h1>

    <div>

        <a href="{{ route('employees.create')}}"  > Create New Employee</a>

    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Willing to Work</th>
                <th>Language(s)</th>
                <th style="width:150px;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($employees as $emp)
                <tr>
                    <td>{{ $emp->first_name }}</td>
                    <td>{{ $emp->willing_to_work ? 'Yes' : 'No' }}</td>
                    <td>{{ $emp->languages->pluck('language_name')->implode(', ') }}</td>
                    <td>
                        <a href="{{ route('employees.edit', $emp->id) }}" class="btn btn-edit">Edit</a>
                        <form action="{{ route('employees.destroy', $emp->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete" onclick="return confirm('Delete this record?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
