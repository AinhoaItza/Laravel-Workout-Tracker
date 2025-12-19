<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Workout Tracker</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    <style>
        /* Welcome page specific styles */
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a4d7a 0%, #2c5f8d 50%, #3d7ba8 100%);
        }

        nav {
            background-color: rgba(26, 77, 122, 0.95);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        nav ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-btn {
            background-color: white;
            color: #1a4d7a;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .login-btn:hover {
            background-color: #ffc107;
            color: #1a4d7a;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
        }

        .hero-section {
            text-align: center;
            padding: 40px 20px 30px;
            color: white;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            margin: 0 0 20px 0;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            color: white;
            border: none;
            padding: 0;
        }

        .hero-section p {
            font-size: 1.3rem;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.6;
            color: #e3f2fd;
        }

        .features-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            max-width: 1100px;
            margin: 50px auto 40px;
            padding: 0 40px;
        }

        .feature-card {
            background: white;
            padding: 30px 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .feature-card .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            color: #1a4d7a;
            font-size: 1.3rem;
            margin: 0 0 12px 0;
            font-weight: 700;
        }

        .feature-card p {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.5;
            margin: 0;
        }

        .cta-section {
            text-align: center;
            padding: 40px 20px 80px;
        }

        .get-started-btn {
            display: inline-block;
            background-color: #ffc107;
            color: #1a4d7a;
            padding: 18px 50px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 800;
            font-size: 1.3rem;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            text-transform: uppercase;
        }

        .get-started-btn:hover {
            background-color: #ffb300;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        }

        footer {
            background-color: rgba(26, 77, 122, 0.95);
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 0;
            font-size: 1rem;
        }

        @media (max-width: 968px) {
            .features-container {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 0 20px;
            }

            .hero-section h1 {
                font-size: 2.5rem;
            }

            .hero-section p {
                font-size: 1.1rem;
            }

            .get-started-btn {
                font-size: 1.1rem;
                padding: 15px 40px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav>
        <a href="/">💪 Workout Tracker</a>
        <a href="/login" class="login-btn">Login</a>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <h1>Join Our Fitness Community!</h1>
        <p>Track your workouts, monitor your progress, and achieve your fitness goals with our comprehensive workout
            tracking system.</p>
    </div>

    <!-- Features Section -->
    <div class="features-container">
        <!-- Card 1 -->
        <div class="feature-card">
            <div class="icon">📊</div>
            <h3>Track Workouts</h3>
            <p>Create custom workout routines with detailed exercises. Log sets, reps, duration, and add notes.</p>
        </div>

        <!-- Card 2 -->
        <div class="feature-card">
            <div class="icon">💪</div>
            <h3>Monitor BMI</h3>
            <p>Calculate and track your Body Mass Index automatically. Update your weight and height to see progress.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="feature-card">
            <div class="icon">🔍</div>
            <h3>Search History</h3>
            <p>Find past workouts instantly with smart search. Filter by difficulty level from beginner to advanced.</p>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="cta-section">
        <a href="/register" class="get-started-btn">Get Started</a>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; Ainhoa Itza Casero 2025</p>
    </footer>
</body>

</html>
