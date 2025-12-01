<!DOCTYPE html>
<html>
<head>
    <title>Student App</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

 </head>
<body>
    <div class="wrapper">
        <div class="container">
            <h1>VIEW STUDENT RECORD</h1>

            <p><strong>Name:</strong> {{ $student->name }}</p>
            <p><strong>Email:</strong> {{ $student->email }}</p>
            <p><strong>Mobile:</strong> {{ $student->mobile }}</p>
            <p><strong>Gender:</strong> {{ $student->gender }}</p>

            <h3>Marks</h3>
            <ul>
                <li>RDBMS: {{ $student->sub1 }}</li>
                <li>WTP:   {{ $student->sub2 }}</li>
                <li>JAVA:  {{ $student->sub3 }}</li>
                <li>C:     {{ $student->sub4 }}</li>
                <li>FCO:   {{ $student->sub5 }}</li>
            </ul>

            <p><strong>Total:</strong> {{ $student->total }}</p>
            <p><strong>Percentage:</strong> {{ $student->percentage }}%</p>
            <p><strong>Result:</strong> {{ $student->result }}</p>
            <p><strong>Grade:</strong> {{ $student->grade }}</p>

            <a href="{{ route('students.index') }}">Back to record</a>
        </div>
    </div>
</body>
</html>
