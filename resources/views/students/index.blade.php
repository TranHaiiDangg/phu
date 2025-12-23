@extends('layout.app')

@section('content')
<a href="/students/create">➕ Thêm sinh viên</a>
<a href="/students/by-class">📘 Xem theo lớp</a>

<table>
    <tr>
        <th>ID</th>
        <th>Họ tên</th>
        <th>Quê quán</th>
        <th>Lớp</th>
        <th>Toán</th>
        <th>Lý</th>
        <th>Hóa</th>
        <th>TB</th>
        <th>Thao tác</th>
    </tr>

    @foreach($students as $st)
    <tr>
        <td>{{ $st->id }}</td>
        <td>{{ $st->name }}</td>
        <td>{{ $st->hometown }}</td>
        <td>{{ $st->classroom->name }}</td>
        <td>{{ $st->math }}</td>
        <td>{{ $st->physics }}</td>
        <td>{{ $st->chemistry }}</td>
        <td>{{ $st->average }}</td>
        <td>
            <a href="/students/details/{{ $st->id }}">Chi tiết</a>
            <a href="/students/edit/{{ $st->id }}">Sửa</a>
            <a href="/students/delete/{{ $st->id }}"
               onclick="return confirm('Xóa sinh viên này?')">Xóa</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection
