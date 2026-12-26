<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find a Donor | Blood Donor Finder</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f6;
            color: #252525;
        }

        nav {
            background: white;
            padding: 22px 8%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        nav a {
            color: #cf263d;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
        }

        .container {
            max-width: 750px;
            margin: 55px auto;
            padding: 40px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.07);
        }

        h1 {
            color: #cf263d;
            margin-bottom: 12px;
            text-align: center;
        }

        .description {
            text-align: center;
            color: #777;
            margin-bottom: 35px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 13px;
            margin-bottom: 22px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #cf263d;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #a91d31;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #cf263d;
            text-decoration: none;
        }

        .results {
            margin-top: 40px;
        }

        .results h2 {
            color: #cf263d;
            margin-bottom: 20px;
        }

        .donor-card {
            border: 1px solid #eee;
            border-left: 5px solid #cf263d;
            border-radius: 9px;
            padding: 20px;
            margin-bottom: 18px;
            background: #fffafa;
        }

        .donor-card h3 {
            margin-bottom: 12px;
        }

        .donor-card p {
            margin: 8px 0;
            color: #555;
        }

        .blood {
            color: #cf263d;
            font-weight: bold;
        }

        .no-results {
            padding: 20px;
            background: #fff1f2;
            border-radius: 8px;
            text-align: center;
            color: #a91d31;
        }

        .error {
            color: #cf263d;
            margin-bottom: 15px;
        }

        @media (max-width: 700px) {
            .container {
                margin: 35px 15px;
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="/">🩸 Blood Donor Finder</a>
</nav>

<div class="container">

    <h1>Find a Blood Donor</h1>

    <p class="description">
        Search for available blood donors near you.
    </p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/find-donor') }}" method="GET">

        <label for="blood_group">Select Blood Group</label>

        <select id="blood_group" name="blood_group">
            <option value="">Select Blood Group</option>

            @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                <option value="{{ $group }}"
                    {{ request('blood_group') == $group ? 'selected' : '' }}>
                    {{ $group }}
                </option>
            @endforeach
        </select>

        <label for="location">Location</label>

        <input
            type="text"
            id="location"
            name="location"
            placeholder="Enter your city or district"
            value="{{ request('location') }}"
        >

        <button type="submit">Search Donors</button>

    </form>

    @if (isset($donors))

        <div class="results">

            <h2>Search Results ({{ $donors->count() }})</h2>

            @forelse ($donors as $donor)

                <div class="donor-card">

                    <h3>{{ $donor->full_name }}</h3>

                    <p>
                        Blood Group:
                        <span class="blood">
                            {{ $donor->blood_group }}
                        </span>
                    </p>

                    <p>Location: {{ $donor->location }}</p>

                    <p>Contact: {{ $donor->phone }}</p>

                    <p>Availability: Available</p>

                </div>

            @empty

                <div class="no-results">
                    <h3>No Donors Found</h3>
                    <p>
                        Sorry, no available donors match your search.
                        Try another blood group or location.
                    </p>
                </div>

            @endforelse

        </div>

    @endif

    <a href="/" class="back">← Back to Home</a>

</div>

</body>
</html>