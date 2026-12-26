
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Blood Donor Finder | Donate Blood, Save Lives</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            color: #252525;
            background: #ffffff;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 11%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo {
            font-size: 23px;
            font-weight: bold;
            color: #cf263d;
            text-decoration: none;
        }

        .logo span {
            color: #252525;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .nav-links a {
            color: #252525;
            text-decoration: none;
            font-weight: bold;
            font-size: 15px;
        }

        .nav-links a:hover {
            color: #cf263d;
        }

        .nav-button {
            background: #cf263d;
            color: white !important;
            padding: 15px 23px;
            border-radius: 9px;
        }
        .nav-links form {
            margin: 0;
}

        .nav-links button.nav-button {
           border: none;
           cursor: pointer;
           font-size: 15px;
           font-weight: bold;
}
        .hero {
            background: #fff5f6;
            padding: 100px 11%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }

        .hero-content {
            max-width: 540px;
        }

        .tag {
            display: inline-block;
            background: #ffe1e5;
            color: #cf263d;
            padding: 12px 17px;
            border-radius: 30px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 62px;
            line-height: 1.15;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #cf263d;
        }

        .hero p {
            color: #777;
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .button {
            display: inline-block;
            padding: 15px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .primary {
            background: #cf263d;
            color: white;
        }

        .primary:hover {
            background: #a91d31;
        }

        .secondary {
            border: 1px solid #cf263d;
            color: #cf263d;
        }

        .secondary:hover {
            background: #ffe1e5;
        }

        .hero-image {
            width: 45%;
            min-height: 370px;
            background: linear-gradient(135deg, #d52643, #98152b);
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 25px;
            color: white;
        }

        .blood-drop {
            font-size: 125px;
        }

        .hero-image h3 {
            background: white;
            color: #cf263d;
            padding: 20px 25px;
            border-radius: 12px;
            text-align: center;
        }

        .section {
            padding: 80px 11%;
            text-align: center;
        }

        .section h2 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .section-description {
            color: #777;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .blood-groups {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .blood-card {
            padding: 30px;
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff8f9;
        }

        .blood-card h3 {
            font-size: 28px;
            color: #cf263d;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            padding: 30px;
            background: #fff5f6;
            border-radius: 12px;
        }

        .step-card h3 {
            color: #cf263d;
            margin-bottom: 12px;
        }

        .step-card p {
            color: #777;
            line-height: 1.6;
        }

        footer {
            background: #252525;
            color: white;
            text-align: center;
            padding: 30px;
        }

        footer p {
            color: #ddd;
            margin-top: 10px;
        }

        @media(max-width: 900px) {
            nav {
                padding: 20px 5%;
                flex-wrap: wrap;
                gap: 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                gap: 15px;
            }

            .hero {
                flex-direction: column;
                padding: 60px 7%;
            }

            .hero-content,
            .hero-image {
                width: 100%;
                max-width: none;
            }

            .hero h1 {
                font-size: 45px;
            }

            .blood-groups {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 500px) {
            .nav-links {
                width: 100%;
            }

            .blood-groups {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero h1 {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav>
        <a href="/" class="logo">🩸 Blood<span>Donor Finder</span></a>

       

<div class="nav-links">
    <a href="/">Home</a>
    <a href="#blood-groups">Blood Groups</a>
    <a href="#how-it-works">How It Works</a>
    <a href="#about">About</a>
    <a href="#contact">Contact</a>

    <a href="{{ url('/find-donor') }}" class="nav-button">
        Find a Donor
    </a>

    @guest
        <a href="{{ url('/login') }}">Login</a>

        <a href="{{ url('/register') }}" class="nav-button">
            Create Account
        </a>
    @endguest

    @auth
        <span>Welcome, {{ Auth::user()->name }}</span>

        <a href="{{ url('/my-donor-profile') }}" class="nav-button">
            My Donor Profile
        </a>

        <form action="{{ url('/logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-button">
                Logout
            </button>
        </form>
    @endauth
</div>


    </nav>

    <!-- Hero Section -->
    <section class="hero">

        <div class="hero-content">

            <span class="tag">Every Drop Counts 💗</span>

            <h1>
                Donate Blood,<br>
                <span>Save Lives.</span>
            </h1>

            <p>
                Finding a blood donor should never be difficult.
                Connect with potential blood donors and help save
                lives through a simple and accessible platform.
            </p>

            <div class="hero-buttons">

                <a href="{{ url('/find-donor') }}" class="button primary">
                    Find a Donor →
                </a>

                <a href="{{ url('/register-donor') }}" class="button secondary">
                    Become a Donor
                </a>

            </div>

        </div>

        <div class="hero-image">
            <div class="blood-drop">🩸</div>

            <h3>Be Someone's Reason to Live 💗</h3>
        </div>

    </section>

    <!-- Blood Groups Section -->
    <section class="section" id="blood-groups">

        <h2>Find Your Blood Group</h2>

        <p class="section-description">
            Every blood group is important. Find donors according
            to your required blood group.
        </p>

        <div class="blood-groups">

            @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)

                <div class="blood-card">
                    <h3>{{ $group }}</h3>
                </div>

            @endforeach

        </div>

        <br><br>

        <a href="{{ url('/find-donor') }}" class="button primary">
            Search Available Donors
        </a>

    </section>

    <!-- How It Works -->
    <section class="section" id="how-it-works">

        <h2>How It Works</h2>

        <p class="section-description">
            Finding a blood donor is simple with Blood Donor Finder.
        </p>

        <div class="steps">

            <div class="step-card">
                <h3>1. Search Donors</h3>
                <p>
                    Select your required blood group and enter
                    your location to find available donors.
                </p>
            </div>

            <div class="step-card">
                <h3>2. Find a Match</h3>
                <p>
                    View donors who match your blood group
                    and location requirements.
                </p>
            </div>

            <div class="step-card">
                <h3>3. Connect</h3>
                <p>
                    Connect with suitable donors to coordinate
                    blood donation.
                </p>
            </div>

        </div>

    </section>

    <!-- About Section -->
    <section class="section" id="about">

        <h2>About Blood Donor Finder</h2>

        <p class="section-description">
            Blood Donor Finder is a platform designed to connect
            people who need blood with potential blood donors.
            Our aim is to make finding blood donors easier,
            faster and more accessible.
        </p>

    </section>

    <!-- Contact Section -->
    <section class="section" id="contact">

        <h2>Contact Us</h2>

        <p class="section-description">
            Together, we can make a difference.
            Every donation can help save a life.
        </p>

    </section>

    <!-- Footer -->
    <footer>

        <h3>🩸 Blood Donor Finder</h3>

        <p>Donate Blood, Save Lives.</p>

        <p>&copy; {{ date('Y') }} Blood Donor Finder. All rights reserved.</p>

    </footer>

</body>
</html>
