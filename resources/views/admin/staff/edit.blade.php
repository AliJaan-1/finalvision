@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Edit Staff</h2>
    <form action="{{ route('staff.update', $staff->staff_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="staff_id" value="{{ $staff->staff_id }}" disabled class="w-full mb-2 border p-2 rounded bg-gray-100">

        <input type="text" name="full_name" value="{{ $staff->full_name }}" class="w-full mb-2 border p-2 rounded">
        <input type="text" name="phone" value="{{ $staff->phone }}" class="w-full mb-2 border p-2 rounded">
        <input type="text" name="cnic" value="{{ $staff->cnic }}" class="w-full mb-2 border p-2 rounded">

        <select name="gender" class="w-full mb-2 border p-2 rounded">
            <option value="male" {{ $staff->gender == 'male' ? 'selected' : '' }}>Male</option>
            <option value="female" {{ $staff->gender == 'female' ? 'selected' : '' }}>Female</option>
            <option value="other" {{ $staff->gender == 'other' ? 'selected' : '' }}>Other</option>
        </select>

        <input type="date" name="joining_date" value="{{ $staff->joining_date }}" class="w-full mb-2 border p-2 rounded">
        <input type="date" name="end_date" value="{{ $staff->end_date }}" class="w-full mb-2 border p-2 rounded">

        <select name="shift" class="w-full mb-2 border p-2 rounded">
            <option value="">Select Shift</option>
            <option value="day_08_20" {{ $staff->shift == 'day_08_20' ? 'selected' : '' }}>Day 08:00 - 20:00</option>
            <option value="night_20_08" {{ $staff->shift == 'night_20_08' ? 'selected' : '' }}>Night 20:00 - 08:00</option>
            <option value="day_09_18" {{ $staff->shift == 'day_09_18' ? 'selected' : '' }}>Day 09:00 - 18:00</option>
            <option value="day_10_19" {{ $staff->shift == 'day_10_19' ? 'selected' : '' }}>Day 10:00 - 19:00</option>
        </select>
        <input type="number" name="salary" value="{{ $staff->salary }}" class="w-full mb-2 border p-2 rounded">
        <input type="text" name="designation" value="{{ $staff->designation }}" placeholder="Designation" class="w-full mb-2 border p-2 rounded">

        @if($staff->image)
            <img src="{{ asset('storage/'.$staff->image) }}" class="h-16 w-16 rounded mb-2">
        @endif
        <input type="file" name="image" class="w-full mb-2 border p-2 rounded">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>
@endsection
