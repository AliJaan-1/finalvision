@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Staff List</h2>

    {{-- 🔎 Filters --}}
    <form method="GET" action="{{ route('staff.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, phone, CNIC" class="border p-2 rounded w-64">

        <select name="shift" class="border p-2 rounded">
            <option value="">All Shifts</option>
            <option value="day_08_20" {{ request('shift') == 'day_08_20' ? 'selected' : '' }}>Day 08:00 - 20:00</option>
            <option value="night_20_08" {{ request('shift') == 'night_20_08' ? 'selected' : '' }}>Night 20:00 - 08:00</option>
            <option value="day_09_18" {{ request('shift') == 'day_09_18' ? 'selected' : '' }}>Day 09:00 - 18:00</option>
            <option value="day_10_19" {{ request('shift') == 'day_10_19' ? 'selected' : '' }}>Day 10:00 - 19:00</option>
        </select>

        <input type="date" name="from_date" value="{{ request('from_date') }}" class="border p-2 rounded">
        <input type="date" name="to_date" value="{{ request('to_date') }}" class="border p-2 rounded">

        <button class="bg-blue-500 text-white px-3 py-2 rounded">Filter</button>
        <a href="{{ route('staff.index') }}" class="bg-gray-400 text-white px-3 py-2 rounded">Reset</a>
    </form>

    {{-- Staff Table --}}
    <a href="{{ route('staff.create') }}" class="bg-green-500 text-white px-3 py-2 rounded">+ Add Staff</a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2">Staff ID</th>
                <th class="border px-4 py-2">Image</th>
                <th class="border px-4 py-2">Full Name</th>
                <th class="border px-4 py-2">Phone</th>
                <th class="border px-4 py-2">CNIC</th>
                <th class="border px-4 py-2">Gender</th>
                <th class="border px-4 py-2">Joining Date</th>
                <th class="border px-4 py-2">End Date</th>
                <th class="border px-4 py-2">Shift</th>
                <th class="border px-4 py-2">Salary</th>
                <th class="border px-4 py-2">Designation</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($staff as $member)
            <tr>
                <td class="border px-4 py-2">{{ $member->staff_id }}</td>
                <td class="border px-4 py-2">
                    @if($member->image)
                        <img src="{{ asset('storage/'.$member->image) }}" class="h-12 w-12 rounded-full">
                    @else
                        -
                    @endif
                </td>
                <td class="border px-4 py-2">{{ $member->full_name }}</td>
                <td class="border px-4 py-2">{{ $member->phone }}</td>
                <td class="border px-4 py-2">{{ $member->cnic }}</td>
                <td class="border px-4 py-2">{{ ucfirst($member->gender) }}</td>
                <td class="border px-4 py-2">{{ $member->joining_date }}</td>
                <td class="border px-4 py-2">{{ $member->end_date ?? '-' }}</td>
                <td class="border px-4 py-2">
                    @switch($member->shift)
                        @case('day_08_20')
                            Day 08:00 - 20:00
                            @break
                        @case('night_20_08')
                            Night 20:00 - 08:00
                            @break
                        @case('day_09_18')
                            Day 09:00 - 18:00
                            @break
                        @case('day_10_19')
                            Day 10:00 - 19:00
                            @break
                        @default
                            {{ $member->shift }}
                    @endswitch
                </td>
                <td class="border px-4 py-2">{{ number_format($member->salary, 2) }}</td>
                <td class="border px-4 py-2">{{ $member->designation ?? '-' }}</td>
                <td class="border px-4 py-2">
                    <a href="{{ route('staff.show', $member->staff_id) }}" class="bg-green-500 text-white px-2 py-1 rounded mr-1">View Attendance</a>
                    <a href="{{ route('staff.edit', $member->staff_id) }}" class="bg-blue-500 text-white px-2 py-1 rounded mr-1">Edit</a>
                    <form action="{{ route('staff.destroy', $member->staff_id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="12" class="text-center py-4">No staff found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
