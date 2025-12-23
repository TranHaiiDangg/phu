@extends('layout.app')

@section('content')
<h3>Chi tiết sinh viên</h3>

<p>Họ tên: {{ $student->name }}</p>
<p>Quê quán: {{ $student->hometown }}</p>
<p>Lớp: {{ $student->classroom->name }}</p>
<p>Toán: {{ $student->math }}</p>
<p>Lý: {{ $student->physics }}</p>
<p>Hóa: {{ $student->chemistry }}</p>
<p>Điểm TB: {{ $student->average }}</p>

<a href="/students">⬅ Quay lại</a>
@endsection
@extends('layout.app')