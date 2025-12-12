<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2rem;
            text-align: center;
        }
        .back-btn {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            margin-bottom: 20px;
            font-weight: 600;
            transition: transform 0.3s ease;
        }
        .back-btn:hover { transform: translateX(-5px); }
        form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
        }
        .form-group { margin-bottom: 20px; }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-top: 10px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }
        .error {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/students" class="back-btn">← Back to List</a>
        <h1>➕ Add New Student</h1>
        <form action="/students" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">📝 Full Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Enter student name" required>
                @error('name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="age">👤 Age:</label>
                <input type="number" id="age" name="age" value="{{ old('age') }}" placeholder="Enter age" required>
                @error('age')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="course">📖 Course:</label>
                <input type="text" id="course" name="course" value="{{ old('course') }}" placeholder="e.g., BSIT, BSCS" required>
                @error('course')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="year_level">🎯 Year Level:</label>
                <input type="text" id="year_level" name="year_level" value="{{ old('year_level') }}" placeholder="e.g., 1st Year" required>
                @error('year_level')<div class="error">{{ $message }}</div>@enderror
            </div>
            <button type="submit">✅ Add Student</button>
        </form>
    </div>
</body>
</html>
