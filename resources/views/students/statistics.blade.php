@extends('layout.app')

@section('content')
<h3>Sinh viên đậu (TB ≥ 5)</h3>
<ul>
@foreach($passStudents as $st)
    <li>{{ $st->name }} - {{ $st->average }}</li>
@endforeach
</ul>

<h3>Sinh viên có ít nhất 1 môn 10 điểm</h3>
<ul>
@foreach($excellentStudents as $st)
    <li>{{ $st->name }}</li>
@endforeach
</ul>
@endsection
@extends('layout.app')