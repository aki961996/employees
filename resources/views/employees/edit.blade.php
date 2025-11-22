<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>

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

        form {
            background: #fff;
            padding: 20px;
            border-radius: 6px;
            width: 100%;
            max-width: 500px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn-submit {
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            border: none;
            padding: 10px;
            cursor: pointer;
            border-radius: 4px;
        }
    </style>

</head>

<body>

    <h1>Edit Employee</h1>

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

      
        <label for="full_name">Employee Full Name:</label>
        <input type="text" id="first_name" name="first_name" value="{{ $employee->first_name }}" required>
         <label for="last_name">Employee Last Name:</label>
        <input type="text" id="last_name" name="last_name" value="{{ $employee->last_name }}" >

       
        <label for="willing_to_work">Willing to Work?</label>
        <select id="willing_to_work" name="willing_to_work" required>
            <option value="1" {{ $employee->willing_to_work == 1 ? 'selected' : '' }}>Yes</option>
            <option value="0" {{ $employee->willing_to_work == 0 ? 'selected' : '' }}>No</option>
        </select>

      
        <label>Select Languages:</label>
        @foreach ($languages as $lang)
            <label>
                <input type="checkbox" name="languages[]" value="{{ $lang->id }}"
                    {{ $employee->languages->contains($lang->id) ? 'checked' : '' }}>
                {{ $lang->language_name }}
            </label><br>
        @endforeach

        <br>

        <button type="submit" class="btn-submit">Update Employee</button>
    </form>

</body>

</html>
