<h1>Election Results</h1>

<table border="1">
<tr>
    <th>Candidate</th>
    <th>Votes</th>
</tr>

@foreach($results as $result)
<tr>
    <td>{{ $result->candidate->name }}</td>
    <td>{{ $result->total }}</td>
</tr>
@endforeach
</table>