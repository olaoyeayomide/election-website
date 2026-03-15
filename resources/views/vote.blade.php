<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Voting Portal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .position {
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
        }

        .candidate {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .candidate input {
            margin-right: 10px;
        }

        .btn {
            background: #2563eb;
            color: #fff;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn:hover {
            background: #1e40af;
        }

        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>

<!-- MESSAGE(SUCCESS/ ERROR) -->
    <div class="container">
    <h1>Student Voting Portal</h1>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif





<!-- VOTING FORNM(CORE PART) -->
<form method="POST" action="{{ route('vote.cast') }}">
    @csrf

    <input type="hidden" name="student_id" value="{{ $studentId }}">
    <input type="hidden" name="election_id" value="{{ $electionId }}">

    @foreach($positions as $position)
        <div class="position">
            <h3>{{ $position->name }}</h3>

            @foreach($position->candidates as $candidate)
                <label class="candidate">
                   <input 
                        type="radio" 
                        name="votes[{{ $position->id }}]" 
                        value="{{ $candidate->id }}" 
                        required
                    >


                    {{ $candidate->student->full_name }}
                </label>
            @endforeach
        </div>
    @endforeach

    <button type="submit" class="btn">Submit Vote</button>
</form>
</div>
</body>
</html>
