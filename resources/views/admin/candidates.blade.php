<h2>Add Candidate</h2>

<form method="POST" action="/admin/candidates">
    @csrf
    <input type="text" name="name" placeholder="Candidate name">

    <select name="position_id">
        @foreach($positions as $position)
            <option value="{{ $position->id }}">{{ $position->name }}</option>
        @endforeach
    </select>

    <button type="submit">Add Candidate</button>
</form>

<h2>All Candidates</h2>
<ul>
@foreach($candidates as $candidate)
    <li>{{ $candidate->name }} - {{ $candidate->position->name }}</li>
@endforeach
</ul>