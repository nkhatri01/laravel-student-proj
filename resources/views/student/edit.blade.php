<!DOCTYPE html>
<html>
<head>
   <title>Student App</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<body>
    <div class="wrapper">
        <div class="container">
            <h1> UPDATE STUDENT DATA</h1>

            @if ($errors->any())
                <div style="color: red;">
                    <ul>
                        @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.update', $student->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>Mobile:</label>
                    <input type="text" name="mobile" value="{{ old('mobile', $student->mobile) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender" required>
                        <option value="">--Select--</option>
                        <option value="male" {{ old('gender', $student->gender)=='male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $student->gender)=='female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
                <br><br>
                <div class="form-group">
                    <label>RDBMS:</label>
                    <input type="number" name="sub1" min="0" max="100" value="{{ old('sub1', $student->sub1) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>WTP:</label>
                    <input type="number" name="sub2" min="0" max="100" value="{{ old('sub2', $student->sub2) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>JAVA:</label>
                    <input type="number" name="sub3" min="0" max="100" value="{{ old('sub3', $student->sub3) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>C:</label>
                    <input type="number" name="sub4" min="0" max="100" value="{{ old('sub4', $student->sub4) }}" required><br><br>
                </div>
                <div class="form-group">
                    <label>FCO:</label>
                    <input type="number" name="sub5" min="0" max="100" value="{{ old('sub5', $student->sub5) }}" required><br><br>
                </div>
                <button type="submit" class="submit">Update</button>
            </form><br><br>
            <a href="{{ route('students.index') }}">Back to record</a>
        </div>
        
    </div>
    
    

</body>
</html>
