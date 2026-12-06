
<x-layouts.app title="Create Student">
    <h1>Register New Student</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" />
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="phone" label="Phone" />
        <x-form-textarea name="address" label="Address" />
        <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

        <button type="submit" class="btn">Save Student</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>
</x-layouts.app>
