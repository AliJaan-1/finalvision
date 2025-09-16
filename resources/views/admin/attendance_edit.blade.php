@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.dashboard', ['active_section' => 'attendance']) }}" class="text-blue-600 hover:text-blue-800">
                        ← Back to Attendance
                    </a>
                    <h1 class="text-2xl font-bold text-gray-800">Edit Attendance</h1>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">✏️ Edit Attendance Record</h2>

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('attendance.update', $attendance->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Fixed Fields (Read-only) -->
                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Staff ID</label>
                            <input type="text" value="{{ $attendance->staff_id }}" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Staff Name</label>
                            <input type="text" value="{{ $attendance->full_name }}" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Date</label>
                            <input type="text" value="{{ \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') }}" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" readonly>
                        </div>

                        <!-- Editable Fields -->
                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Status *</label>
                            <select name="status" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light" required>
                                <option value="Present" {{ $attendance->status == 'Present' ? 'selected' : '' }}>Present</option>
                                <option value="Absent" {{ $attendance->status == 'Absent' ? 'selected' : '' }}>Absent</option>
                                <option value="Leave" {{ $attendance->status == 'Leave' ? 'selected' : '' }}>Leave</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Time In</label>
                            <input type="time" name="time_in" value="{{ $attendance->time_in }}" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Time Out</label>
                            <input type="time" name="time_out" value="{{ $attendance->time_out }}" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-white mb-2">Working Hours</label>
                            <input type="number" name="working_hours" value="{{ $attendance->working_hours }}" step="0.01" class="w-full px-3 py-2 bg-card-bg border border-border-color rounded-lg text-white focus:ring-2 focus:ring-text-light focus:border-text-light">
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-4 mt-8">
                        <a href="{{ route('admin.dashboard', ['active_section' => 'attendance']) }}" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Update Attendance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
