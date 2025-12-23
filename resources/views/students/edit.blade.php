@extends('layout.app')

@section('content')
<h3>Sửa sinh viên</h3>

<form method="POST" action="/students/update/{{ $student->id }}">
    @csrf

    Họ tên: <input type="text" name="name" value="{{ $student->name }}"><br><br>
    Quê quán: <input type="text" name="hometown" value="{{ $student->hometown }}"><br><br>

    Lớp:
    <select name="classroom_id">
        @foreach($classrooms as $c)
            <option value="{{ $c->id }}"
                {{ $student->classroom_id == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select><br><br>

    Toán: <input type="number" step="0.1" name="math" value="{{ $student->math }}"><br><br>
    Lý: <input type="number" step="0.1" name="physics" value="{{ $student->physics }}"><br><br>
    Hóa: <input type="number" step="0.1" name="chemistry" value="{{ $student->chemistry }}"><br><br>

    <button type="submit">Cập nhật</button>
</form>
@endsection
@extends('layout.app')