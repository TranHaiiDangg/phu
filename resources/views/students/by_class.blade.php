@extends('layout.app')

@section('content')
<div class="card">
    <h3>Danh sách sinh viên theo lớp</h3>

    <form method="GET">
        <div class="stack" style="align-items: flex-end; gap: 12px; flex-wrap: wrap;">
            <div style="min-width: 200px;">
                <label for="classroom_id">Chọn lớp</label>
                <select id="classroom_id" name="classroom_id">
                    @foreach($classrooms as $c)
                        <option value="{{ $c->id }}" {{ (isset($selectedClassroomId) && $selectedClassroomId == $c->id) ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit">Hiển thị</button>
        </div>
    </form>

    @if(isset($selectedClassroomId))
        @if(count($students) > 0)
        <table>
            <tr>
                <th>Họ tên</th>
                <th>Lớp</th>
                <th>Điểm TB</th>
            </tr>
            @foreach($students as $st)
            <tr>
                <td>{{ $st->name }}</td>
                <td>{{ $st->classroom->name }}</td>
                <td>{{ number_format($st->average, 2) }}</td>
            </tr>
            @endforeach
        </table>
        @else
            <p class="muted" style="margin-top: 12px;">Không có sinh viên trong lớp đã chọn.</p>
        @endif
    @endif
</div>
@endsection