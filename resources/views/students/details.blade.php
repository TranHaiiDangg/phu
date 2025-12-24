@extends('layout.app')

@section('content')
<div class="card">
    <h3>Chi tiết sinh viên</h3>

    <p><strong>Họ tên:</strong> {{ $student->name }}</p>
    <p><strong>Quê quán:</strong> {{ $student->hometown }}</p>
    <p><strong>Lớp:</strong> {{ $student->classroom->name }}</p>
    <p><strong>Toán:</strong> {{ number_format($student->math, 1) }}</p>
    <p><strong>Lý:</strong> {{ number_format($student->physics, 1) }}</p>
    <p><strong>Hóa:</strong> {{ number_format($student->chemistry, 1) }}</p>
    <p><strong>Điểm TB:</strong> {{ number_format($student->average, 2) }}</p>

    <div class="stack" style="margin-top: 12px;">
        <a class="button" href="/students/edit/{{ $student->id }}">Sửa</a>
        <a class="button" href="/students">⬅ Quay lại</a>
    </div>
</div>
@endsection