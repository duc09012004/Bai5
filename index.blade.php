@extends('layouts.app')

@section('content')
<div class="mt-4">
    <h2>Danh sách Đặt Lịch</h2>
    <a href="{{ route('appointments.create') }}" class="btn btn-primary mb-3">+ Đặt lịch mới</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Ngày</th>
                <th>Giờ</th>
                <th>Ghi chú</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $app)
            <tr>
                <td>{{ $app->id }}</td>
                <td>{{ $app->customer_name }}</td>
                <td>{{ $app->appointment_date->format('d/m/Y') }}</td>
                <td>{{ $app->appointment_time->format('H:i') }}</td>
                <td>{{ $app->note ?? '-' }}</td>
                <td>
                    <form action="{{ route('appointments.destroy', $app) }}" method="POST" 
                          onsubmit="return confirm('Xác nhận hủy lịch này?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hủy lịch</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center py-4">Chưa có lịch đặt nào.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $appointments->links() }}
</div>
@endsection