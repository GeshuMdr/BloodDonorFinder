
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Donor Profile | Blood Donor Finder</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #fff5f6;
            color: #252525;
        }

        nav {
            background: white;
            padding: 22px 8%;
            box-shadow: 0 2px 10px #00000010;
        }

        nav a {
            color: #cf263d;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .container {
            max-width: 600px;
            margin: 55px auto;
            padding: 35px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 5px 25px #00000010;
        }

        h1 {
            text-align: center;
            color: #cf263d;
        }

        p {
            text-align: center;
            color: #777;
            margin-bottom: 30px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 13px;
            margin-bottom: 20px;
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
            margin-top: 20px;
            color: #cf263d;
            text-decoration: none;
        }

        .error {
            color: #cf263d;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        .success {
            background: #e5f8e9;
            color: #187a35;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
            text-align: center;
        }

        @media(max-width: 650px) {
            .container {
                margin: 25px 15px;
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

    <h1>My Donor Profile</h1>
    <p>Manage your blood donor information.</p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            Please correct the errors below.
        </div>
    @endif

    <form action="/my-donor-profile" method="POST">
        @csrf
        @method('PUT')

        <label>Full Name</label>
        <input type="text" name="full_name"
               value="{{ old('full_name', $donor->full_name) }}" required>
        @error('full_name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Phone Number</label>
        <input type="tel" name="phone"
               value="{{ old('phone', $donor->phone) }}" required>
        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Blood Group</label>
        <select name="blood_group" required>
            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                <option value="{{ $group }}"
                    {{ old('blood_group', $donor->blood_group) == $group ? 'selected' : '' }}>
                    {{ $group }}
                </option>
            @endforeach
        </select>
        @error('blood_group')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Location</label>
        <input type="text" name="location"
               value="{{ old('location', $donor->location) }}" required>
        @error('location')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Donor Availability</label>
        <select name="is_available" required>
            <option value="1" {{ old('is_available', $donor->is_available) == 1 ? 'selected' : '' }}>
                Available
            </option>
            <option value="0" {{ old('is_available', $donor->is_available) == 0 ? 'selected' : '' }}>
                Unavailable
            </option>
        </select>
        @error('is_available')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update My Profile</button>
    </form>

    <a href="/" class="back">← Back to Home</a>

</div>

</body>
</html>
