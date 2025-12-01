<!DOCTYPE html>
<html>
<head>
    <title>Students App</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        *{
            box-sizing:border-box;
        }
        body{
            background: #efc1c1ff;
            justify-content:center;
            padding:20px;
            display: flex;
                
        }
        .container h1{
            width:100%;
            margin:0 auto;
            justify-content:center;
            text-align:center;
        }
    </style>
</head>
<body>
<div class="container">
<h1>STUDENTS RECORDS</h1>
<br><br>
@if(session('success'))
    <div style="color: green; font-weight:bold">{{ session('Record added successfully 🥳🎊🎉') }}</div>
@endif



<a href="{{ route('students.create') }}" 
    style="text-decoration:none;
            background:black;
            color:white;
            padding:10px;
            font-size:22px;
            border-radius:5px;
    "
>Create Student 👧👦</a>

<br><br>

<table  cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Total</th>
            <th>%</th>
            <th>Result</th>
            <th>Grade</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($students as $index => $s)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $s->name }}</td>
            <td>{{ $s->email }}</td>
            <td>{{ $s->mobile }}</td>
            <td>{{ $s->total }}</td>
            <td>{{ $s->percentage }}</td>
            <td>{{ $s->result }}</td>
            <td>{{ $s->grade }}</td>
            <td>
                {{-- View --}}
                <button style=" background:blue;  border:none; height:30px; padding:5px;">
                    <a href="{{ route('students.show', $s->id) }}"
                         style=
                                "text-decoration:none;
                                 color:white;
                                 font-weight:bold"
                        >View 👀
                    </a>
                </button>

                {{-- Edit --}}
                <button style=" background:green; border:none; height:30px; padding:5px;"  >
                    <a href="{{ route('students.edit', $s->id) }}"
                        style="
                                text-decoration:none;  
                                color:white; 
                                font-weight:bold">
                            Update 📝
                    </a>
                </button>

                {{-- Delete --}}
                <form action="{{ route('students.destroy', $s->id) }}"
                      method="POST"
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            onclick="return confirm('Delete this student? 🤔💭')"
                            style=" background:red;
                                    text-decoration:none; 
                                    color:white;
                                    font-weight:bold;
                                     border:none;
                                     height:30px;
                                      padding:5px;" >
                        Delete 😁
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9">No students found.</td>
        </tr>
    @endforelse
    </tbody>
</table>
    </div>
</body>
</html>
