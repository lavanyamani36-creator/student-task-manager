<label>Name</label>
<input name="name" value="{{ old('name', $student->name ?? '') }}">
@error('name') <div class="error">{{ $message }}</div> @enderror

<label>Email</label>
<input name="email" value="{{ old('email', $student->email ?? '') }}">
@error('email') <div class="error">{{ $message }}</div> @enderror

<label>Department</label>
<input name="department" value="{{ old('department', $student->department ?? '') }}">
@error('department') <div class="error">{{ $message }}</div> @enderror

<label>Year</label>
<select name="year">
    @foreach ([1, 2, 3, 4] as $y)
        <option value="{{ $y }}" {{ old('year', $student->year ?? '') == $y ? 'selected' : '' }}>
            Year {{ $y }}
        </option>
    @endforeach
</select>
@error('year') <div class="error">{{ $message }}</div> @enderror

<br><br>
<button class="btn-primary">Save</button>
<a class="btn btn-gray" href="{{ route('students.index') }}">Cancel</a>