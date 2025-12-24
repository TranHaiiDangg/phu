@extends('layout.app')

@section('content')
<div class="card">
    <h3>Sinh viên đậu (TB ≥ 5)</h3>
    @if($passStudents->count())
        <table>
            <tr>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Điểm TB</th>
            </tr>
            @foreach($passStudents as $st)
                <tr>
                    <td>{{ $st->name }}</td>
                    <td>{{ optional($st->classroom)->name }}</td>
                    <td>{{ number_format($st->average, 2) }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p class="muted">Chưa có sinh viên đạt.</p>
    @endif
</div>

<div class="card" style="margin-top: 16px;">
    <h3>Sinh viên có ít nhất 1 môn 10 điểm</h3>
    @if($excellentStudents->count())
        <ul>
        @foreach($excellentStudents as $st)
            <li>{{ $st->name }} - {{ optional($st->classroom)->name }}</li>
        @endforeach
        </ul>
    @else
        <p class="muted">Chưa có sinh viên thỏa điều kiện.</p>
    @endif
</div>
@endsection