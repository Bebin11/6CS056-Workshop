<x-shell>
<section>
    <h1>Student form</h1>
    @isset($student)
        <p>Name: {{ $student['name'] }}, Age: {{ $student['age'] }}, Email: {{ $student['email'] }}</p>
        <a href="{{ route('student.form') }}">Try another entry</a>
    @else
        <form method="post" action="{{ route('student.submit') }}">
            @csrf
            <label>Name<input name="name" value="{{ old('name') }}" required></label>
            <label>Email<input name="email" type="email" value="{{ old('email') }}" required></label>
            <label>Age<input name="age" type="number" min="0" value="{{ old('age') }}" required></label>
            <div class="row"><button>Submit</button></div>
        </form>
    @endisset
</section>
</x-shell>
