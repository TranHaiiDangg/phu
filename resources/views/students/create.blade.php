@extends('layout.app')

@section('content')
<h3>Thêm sinh viên</h3>

<form method="POST" action="/students/store">
    @csrf

    Họ tên: <input type="text" name="name"><br><br>
    Quê quán: <input type="text" name="hometown"><br><br>

    Lớp:
    <select name="classroom_id">
        @foreach($classrooms as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select><br><br>

    Toán: <input type="number" step="0.1" name="math"><br><br>
    Lý: <input type="number" step="0.1" name="physics"><br><br>
    Hóa: <input type="number" step="0.1" name="chemistry"><br><br>

    <!-- Không nhập điểm trung bình -->

    <button type="submit">Lưu</button>
</form>
@endsection
@extends('layout.app')
