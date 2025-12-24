@extends('layout.app')

@section('content')
<div class="card">
    <h3>Thêm sinh viên</h3>

    <form method="POST" action="/students/store">
        @csrf

        <div class="field">
            <label for="name">Họ tên</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Nguyễn Văn A">
        </div>

        <div class="field">
            <label for="hometown">Quê quán</label>
            <input id="hometown" type="text" name="hometown" value="{{ old('hometown') }}" placeholder="Đà Nẵng">
        </div>

        <div class="field">
            <label for="classroom_id">Lớp</label>
            <select id="classroom_id" name="classroom_id">
                @foreach($classrooms as $c)
                    <option value="{{ $c->id }}" {{ old('classroom_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label>Điểm</label>
            <div class="stack">
                <input type="number" step="0.1" min="0" max="10" name="math" value="{{ old('math') }}" placeholder="Toán">
                <input type="number" step="0.1" min="0" max="10" name="physics" value="{{ old('physics') }}" placeholder="Lý">
                <input type="number" step="0.1" min="0" max="10" name="chemistry" value="{{ old('chemistry') }}" placeholder="Hóa">
            </div>
            <p class="muted" style="margin:6px 0 0;">Hệ thống tự tính điểm trung bình.</p>
        </div>

        <div class="stack" style="justify-content:flex-end;">
            <a class="button" href="/students">Hủy</a>
            <button type="submit">Lưu</button>
        </div>
    </form>
</div>
@endsection
