@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Add Staff</h2>
    <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="staff_id" placeholder="Staff ID" class="w-full mb-2 border p-2 rounded">

        <input type="text" name="full_name" placeholder="Full Name" class="w-full mb-2 border p-2 rounded">
        <input type="text" name="phone" placeholder="Phone" class="w-full mb-2 border p-2 rounded">
        <input type="text" name="cnic" placeholder="CNIC" class="w-full mb-2 border p-2 rounded">

        <select name="gender" class="w-full mb-2 border p-2 rounded">
            <option value="">Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>

        <input type="date" name="joining_date" class="w-full mb-2 border p-2 rounded">
        <input type="date" name="end_date" class="w-full mb-2 border p-2 rounded">

        <select name="shift" class="w-full mb-2 border p-2 rounded">
            <option value="">Select Shift</option>
            <option value="day_08_20">Day 08:00 - 20:00</option>
            <option value="night_20_08">Night 20:00 - 08:00</option>
            <option value="day_09_18">Day 09:00 - 18:00</option>
            <option value="day_10_19">Day 10:00 - 19:00</option>
        </select>
        <input type="number" name="salary" placeholder="Salary" class="w-full mb-2 border p-2 rounded">
        <input type="text" name="designation" placeholder="Designation" class="w-full mb-2 border p-2 rounded">

        <input type="file" name="image" class="w-full mb-2 border p-2 rounded">

        <button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
    </form>
</div>
@endsection
