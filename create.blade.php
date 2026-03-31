@extends('layouts.app')

@section('content')
<div class="mt-4">
    <h2>Đặt Lịch Mới</h2>

    <form action="{{ route('appointments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Tên khách hàng <span class="text-danger">*</span></label>
            <input type="text" name="customer_name" class="form-control" required value="{{ old('customer_name') }}">
        </div>

        <div class="mb-3">
            <label>Ngày đặt lịch <span class="text-danger">*</span></label>
            <input type="date" name="appointment_date" class="form-control" 
                   value="{{ old('appointment_date') }}" required min="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Giờ đặt lịch <span class="text-danger">*</span></label>
            <input type="time" name="appointment_time" class="form-control" 
                   value="{{ old('appointment_time') }}" required>
        </div>

        <div class="mb-3">
            <label>Ghi chú</label>
            <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Đặt lịch</button>
        <a href="{{ route('appointments.index') }}" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
@endsection