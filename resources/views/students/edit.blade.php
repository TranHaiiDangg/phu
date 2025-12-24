@extends('layout.app')

@section('content')
<div class="card">
    <h3>Sửa sinh viên</h3>

    <form method="POST" action="/students/update/{{ $student->id }}">
        @csrf

        <div class="field">
            <label for="name">Họ tên</label>
            <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}">
        </div>

        <div class="field">
            <label for="hometown">Quê quán</label>
            <input id="hometown" type="text" name="hometown" value="{{ old('hometown', $student->hometown) }}">
        </div>

        <div class="field">
            <label for="classroom_id">Lớp</label>
            <select id="classroom_id" name="classroom_id">
                @foreach($classrooms as $c)
                    <option value="{{ $c->id }}"
                        {{ old('classroom_id', $student->classroom_id) == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label>Điểm</label>
            <div class="stack">
                <input type="number" step="0.1" min="0" max="10" name="math" value="{{ old('math', $student->math) }}" placeholder="Toán">
                <input type="number" step="0.1" min="0" max="10" name="physics" value="{{ old('physics', $student->physics) }}" placeholder="Lý">
                <input type="number" step="0.1" min="0" max="10" name="chemistry" value="{{ old('chemistry', $student->chemistry) }}" placeholder="Hóa">
            </div>
        </div>

        <div class="stack" style="justify-content:flex-end;">
            <a class="button" href="/students">Hủy</a>
            <button type="submit">Cập nhật</button>
        </div>
    </form>
</div>
@endsection