@extends('layout.app')

@section('content')
<h3>Danh sách sinh viên theo lớp</h3>

<form method="GET">
    Lớp:
    <select name="classroom_id">
        @foreach($classrooms as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select>
    <button type="submit">Hiển thị</button>
</form>

@if(count($students) > 0)
<table>
    <tr>
        <th>Họ tên</th>
        <th>Điểm TB</th>
    </tr>
    @foreach($students as $st)
    <tr>
        <td>{{ $st->name }}</td>
        <td>{{ $st->average }}</td>
    </tr>
    @endforeach
</table>
@endif
@endsection
@extends('layout.app')