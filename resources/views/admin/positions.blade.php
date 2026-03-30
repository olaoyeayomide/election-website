<h2>Add Position</h2>

<form method="POST" action="/admin/positions">
    @csrf
    <input type="text" name="name" placeholder="Position name">
    <button type="submit">Add</button>
</form>

<h2>All Positions</h2>
<ul>
@foreach($positions as $position)
    <li>{{ $position->name }}</li>
@endforeach
</ul>