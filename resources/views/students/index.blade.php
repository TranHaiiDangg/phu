@extends('layout.app')

@section('content')
<div class="card">
    <div class="stack" style="justify-content: space-between; align-items: center;">
        <h3 style="margin: 0;">Danh sách sinh viên</h3>
        <div class="stack">
            <a class="button" href="/students/create">➕ Thêm sinh viên</a>
            <a class="button" href="/students/by-class">📘 Xem theo lớp</a>
            <a class="button" href="/students/statistics">📊 Thống kê</a>
        </div>
    </div>

    @if($students->count() === 0)
        <p class="muted" style="margin-top: 12px;">Chưa có sinh viên nào.</p>
    @else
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
                <td>{{ number_format($st->math, 1) }}</td>
                <td>{{ number_format($st->physics, 1) }}</td>
                <td>{{ number_format($st->chemistry, 1) }}</td>
                <td>{{ number_format($st->average, 2) }}</td>
                <td class="actions">
                    <a class="button" href="/students/details/{{ $st->id }}">Chi tiết</a>
                    <a class="button" href="/students/edit/{{ $st->id }}">Sửa</a>
                    <a class="button" href="/students/delete/{{ $st->id }}"
                       onclick="return confirm('Xóa sinh viên này?')">Xóa</a>
                </td>
            </tr>
            @endforeach
        </table>
    @endif
</div>
@endsection
