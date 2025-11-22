<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Employee</title>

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
            background-color: #28a745;
            color: #fff;
            font-size: 16px;
        }
    </style>

</head>

<body>

    <h1>Create Employee</h1>

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf

     
        <label for="full_name">Employee Full Name:</label>
        <input type="text" id="first_name" name="first_name" required>
         <label for="full_name">Employee Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>

       
        <label for="willing_to_work">Willing to Work?</label>
        <select id="willing_to_work" name="willing_to_work" required>
            <option value="">-- Select Option --</option>
            <option value="1">Yes</option>
            <option value="0">No</option>
        </select>

        <!-- Languages (Multiple Select) -->
        {{-- <label for="languages">Select Languages:</label>
        <select id="languages" name="languages[]" multiple required>
            @foreach ($languages as $lang)
                <option value="{{ $lang->id }}">{{ $lang->language_name }}</option>
            @endforeach
        </select> --}}

        @foreach ($languages as $lang)
            <label>
                <input type="checkbox" name="languages[]" value="{{ $lang->id }}"
                    {{ isset($employee) && $employee->languages->contains($lang->id) ? 'checked' : '' }}>
                {{ $lang->language_name }}

            </label>
        @endforeach



        <br>

        <button type="submit" class="btn btn-submit">Save Employee</button>
    </form>

</body>

</html>
