<!DOCTYPE html>
<html>
<head>
    <title>Student App</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="wrapper">
    <div class="container">
        <h1>CREATE INSERT DATA IN STUDENT TABLE </h1>
        <form method="POST" action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}">
        @csrf
        @if(isset($student)) @method('PUT') @endif

    <div class="form-group">
        <label>Name : </label>
        <input name="name" value="{{ old('name', $student->name ?? '') }}" required /><br><br>
    </div>
    <div class="form-group">
        <label>Email : </label>
        <input name="email" value="{{ old('email', $student->email ?? '') }}" required /><br><br>
    </div>
    <div class="form-group">
        <label>Mobile no. : </label>
        <input name="mobile" value="{{ old('mobile', $student->mobile ?? '') }}" required /><br><br>
    </div>
    <div class="form-group">
        <label>Gender : </label>
            <select  name="gender">
                <option value="">Select</option>
                <option style=" background: #efc1c1ff;" value="male" {{ (old('gender', $student->gender ?? '')=='male')? 'selected':'' }}>Male</option>
                <option style=" background: #efc1c1ff;" value="female" {{ (old('gender', $student->gender ?? '')=='female')? 'selected':'' }}>Female</option>
                <option style=" background: #efc1c1ff;" value="other" {{ (old('gender', $student->gender ?? '')=='other')? 'selected':'' }}>Other</option>
            </select><br><br>
    </div>
    
       @php
    $subjects = [
        1 => 'Relational Database Management System',
        2 => 'Web Technology',
        3 => 'JAVA',
        4 => 'C',
        5 => 'Fundamental Of Organization',
    ];
@endphp

@foreach($subjects as $i => $label)
    <label>{{ $label }} :</label>
    <input type="number"
           name="sub{{ $i }}"
           min="0" max="100"
           value="{{ old('sub'.$i, $student->{'sub'.$i} ?? 0) }}"
           required><br><br>
@endforeach

    <button type="submit" class="submit">SAVED ⌛✅</button>
</form>
    </div>
</div>
</body>
</html>


<!-- <form method="POST" action="{{ isset($student) ? route('students.update', $student->id) : route('students.store') }}">
    @csrf
    @if(isset($student)) @method('PUT') @endif
    <label>Name : </label>
    <input name="name" value="{{ old('name', $student->name ?? '') }}" required /><br><br>
    <label>Email : </label>
    <input name="email" value="{{ old('email', $student->email ?? '') }}" required /><br><br>
    <label>Mobile no. : </label>
    <input name="mobile" value="{{ old('mobile', $student->mobile ?? '') }}" required /><br><br>
    <label>Gender : </label>
    <select name="gender">
        <option value="">Select</option>
        <option value="male" {{ (old('gender', $student->gender ?? '')=='male')? 'selected':'' }}>Male</option>
        <option value="female" {{ (old('gender', $student->gender ?? '')=='female')? 'selected':'' }}>Female</option>
        <option value="other" {{ (old('gender', $student->gender ?? '')=='other')? 'selected':'' }}>Other</option>
    </select><br><br>

    
       @php
    $subjects = [
        1 => 'RDBMS',
        2 => 'WTP',
        3 => 'JAVA',
        4 => 'C',
        5 => 'FCO',
    ];
@endphp

@foreach($subjects as $i => $label)
    <label>{{ $label }} :</label>
    <input type="number"
           name="sub{{ $i }}"
           min="0" max="100"
           value="{{ old('sub'.$i, $student->{'sub'.$i} ?? 0) }}"
           required><br><br>
@endforeach

    <button type="submit">Submit</button>
</form>
 -->