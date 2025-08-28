<xaiArtifact artifact_id="5317ddec-e52b-4a10-bc75-7084e0d696ec" artifact_version_id="84204d16-a754-48d9-a6e1-6469e0990681" title="index.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hiring Cafe - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
            color: #333;
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .hero {
            text-align: center;
            padding: 3rem 1rem;
            background: #68d391;
            color: white;
        }
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .job-grid, .candidate-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .job-card, .candidate-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .job-card:hover, .candidate-card:hover {
            transform: translateY(-5px);
        }
        .job-card h3, .candidate-card h3 {
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #4ade80;
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 1.8rem;
            }
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="#" onclick="redirect('login.php')">Login</a>
                <a href="#" onclick="redirect('signup.php')">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="hero">
        <h1>Find Your Dream Job or Top Talent</h1>
        <p>Connect with opportunities or hire skilled professionals today!</p>
    </div>
    <div class="container">
        <h2>Trending Jobs</h2>
        <div class="job-grid">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM jobs LIMIT 3");
            while ($job = mysqli_fetch_assoc($result)) {
                echo "<div class='job-card'>";
                echo "<h3>" . htmlspecialchars($job['title']) . "</h3>";
                echo "<p>" . htmlspecialchars($job['company']) . " - " . htmlspecialchars($job['location']) . "</p>";
                echo "<p>$" . htmlspecialchars($job['salary']) . "</p>";
                echo "<a href='job_details.php?id=" . $job['id'] . "' class='btn'>View Details</a>";
                echo "</div>";
            }
            ?>
        </div>
        <h2>Top Candidates</h2>
        <div class="candidate-grid">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM candidates LIMIT 3");
            while ($candidate = mysqli_fetch_assoc($result)) {
                echo "<div class='candidate-card'>";
                echo "<h3>" . htmlspecialchars($candidate['name']) . "</h3>";
                echo "<p>" . htmlspecialchars($candidate['skills']) . "</p>";
                echo "<a href='candidate_profile.php?id=" . $candidate['id'] . "' class='btn'>View Profile</a>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="59864bac-5ea6-44c1-b3f5-7f749251df3f" artifact_version_id="7e73c784-7089-4732-9014-888c0d828666" title="signup.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    mysqli_query($conn, "INSERT INTO users (email, password, role) VALUES ('$email', '$password', '$role')");
    $user_id = mysqli_insert_id($conn);
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = $role;
    echo "<script>redirect('profile.php');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #2d3748;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #4ade80;
        }
        .link {
            text-align: center;
            margin-top: 1rem;
        }
        .link a {
            color: #68d391;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .form-container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Sign Up</h2>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="candidate">Candidate</option>
                    <option value="recruiter">Recruiter</option>
                </select>
            </div>
            <button type="submit" class="btn">Sign Up</button>
        </form>
        <div class="link">
            <a href="#" onclick="redirect('login.php')">Already have an account? Login</a>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="203a8610-0efd-48ce-96d5-d4a0f5bda806" artifact_version_id="e4408880-b0ad-4e76-8076-4c1d633915c3" title="login.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            echo "<script>redirect('profile.php');</script>";
        } else {
            echo "<p style='color: red; text-align: center;'>Invalid credentials</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #2d3748;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #4ade80;
        }
        .link {
            text-align: center;
            margin-top: 1rem;
        }
        .link a {
            color: #68d391;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .form-container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <div class="link">
            <a href="#" onclick="redirect('signup.php')">Don't have an account? Sign Up</a>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="9db0ade6-8a0b-4733-b40b-3e0229283139" artifact_version_id="584517fd-7982-4527-a243-65c600987c60" title="profile.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirect('login.php');</script>";
    exit;
}
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $role == 'candidate') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $resume = $_FILES['resume']['name'];
    move_uploaded_file($_FILES['resume']['tmp_name'], "uploads/" . $resume);
    mysqli_query($conn, "INSERT INTO candidates (user_id, name, skills, resume) VALUES ('$user_id', '$name', '$skills', '$resume')");
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && $role == 'recruiter') {
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    mysqli_query($conn, "INSERT INTO recruiters (user_id, company) VALUES ('$user_id', '$company')");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d3748;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #4ade80;
        }
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <a href="#" onclick="redirect('logout.php')">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="form-container">
            <h2><?php echo $_SESSION['role'] == 'candidate' ? 'Candidate Profile' : 'Recruiter Profile'; ?></h2>
            <?php if ($role == 'candidate'): ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="skills">Skills</label>
                        <textarea id="skills" name="skills" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="resume">Resume</label>
                        <input type="file" id="resume" name="resume" accept=".pdf">
                    </div>
                    <button type="submit" class="btn">Save Profile</button>
                </form>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="company">Company Name</label>
                        <input type="text" id="company" name="company" required>
                    </div>
                    <button type="submit" class="btn">Save Profile</button>
                </form>
                <a href="#" onclick="redirect('post_job.php')" class="btn" style="margin-top: 1rem;">Post a Job</a>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="c33dc726-91a8-488a-a433-d5237329ba33" artifact_version_id="ed96548e-b8de-4301-92c5-e4d251db33a3" title="post_job.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter') {
    echo "<script>redirect('login.php');</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    mysqli_query($conn, "INSERT INTO jobs (title, company, location, salary, description) VALUES ('$title', '$company', '$location', '$salary', '$description')");
    echo "<script>redirect('index.php');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
 informó

System: I'm sorry, but it seems the artifact for `post_job.php` was cut off. I'll complete it and provide additional necessary files to ensure the Hiring.Cafe clone is fully functional, including job posting, candidate profiles, job search, and interview scheduling. Each file will have internal HTML, CSS, and JavaScript, with visually appealing CSS and JavaScript-based redirection as requested. I'll also ensure the database schema is included and all features are responsive.

Below, I'll provide the completed `post_job.php` and additional files for job details, candidate profiles, job search, interview scheduling, and logout functionality. I'll also include a SQL file to set up the database schema. The CSS will maintain a consistent, professional, and engaging design across all pages.

<xaiArtifact artifact_id="aa6f5473-0ef1-4a49-bae8-355cfe551236" artifact_version_id="332238da-37c8-4ec8-b217-9c64aa90d06c" title="post_job.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter') {
    echo "<script>redirect('login.php');</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    mysqli_query($conn, "INSERT INTO jobs (title, company, location, salary, description) VALUES ('$title', '$company', '$location', '$salary', '$description')");
    echo "<script>redirect('index.php');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d3748;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #4ade80;
        }
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <a href="profile.php">Profile</a>
            <a href="#" onclick="redirect('logout.php')">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="form-container">
            <h2>Post a Job</h2>
            <form method="POST">
                <div class="form-group">
                    <label for="title">Job Title</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="company">Company</label>
                    <input type="text" id="company" name="company" required>
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" required>
                </div>
                <div class="form-group">
                    <label for="salary">Salary</label>
                    <input type="text" id="salary" name="salary" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn">Post Job</button>
            </form>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="4db9401d-1c52-4e29-b44c-27acbdb91f6c" artifact_version_id="f55dfdf7-fa11-4521-a5b6-c88a2378365d" title="job_details.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
$job_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM jobs WHERE id=$job_id"));
if (!$job) {
    echo "<script>redirect('index.php');</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id']) && $_SESSION['role'] == 'candidate') {
    $candidate_id = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO applications (job_id, candidate_id) VALUES ('$job_id', '$candidate_id')");
    echo "<script>alert('Application submitted!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .job-details {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d3748;
            margin-bottom: 1rem;
        }
        p {
            margin-bottom: 0.5rem;
            color: #4a5568;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #4ade80;
        }
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Profile</a>
                <a href="#" onclick="redirect('logout.php')">Logout</a>
            <?php else: ?>
                <a href="#" onclick="redirect('login.php')">Login</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="container">
        <div class="job-details">
            <h2><?php echo htmlspecialchars($job['title']); ?></h2>
            <p><strong>Company:</strong> <?php echo htmlspecialchars($job['company']); ?></p>
            <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
            <p><strong>Salary:</strong> $<?php echo htmlspecialchars($job['salary']); ?></p>
            <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($job['description'])); ?></p>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'candidate'): ?>
                <form method="POST">
                    <button type="submit" class="btn">Apply Now</button>
                </form>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'recruiter'): ?>
                <a href="#" onclick="redirect('schedule_interview.php?job_id=<?php echo $job_id; ?>')" class="btn">Schedule Interview</a>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="6060d408-2c87-4a3c-ad30-846d937e9cfa" artifact_version_id="a1358b3d-c328-4370-8dec-ee5588ed8555" title="candidate_profile.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
$candidate_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$candidate = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM candidates WHERE id=$candidate_id"));
if (!$candidate) {
    echo "<script>redirect('index.php');</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Profile - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .candidate-details {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d3748;
            margin-bottom: 1rem;
        }
        p {
            margin-bottom: 0.5rem;
            color: #4a5568;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background: #4ade80;
        }
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Profile</a>
                <a href="#" onclick="redirect('logout.php')">Logout</a>
            <?php else: ?>
                <a href="#" onclick="redirect('login.php')">Login</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="container">
        <div class="candidate-details">
            <h2><?php echo htmlspecialchars($candidate['name']); ?></h2>
            <p><strong>Skills:</strong> <?php echo htmlspecialchars($candidate['skills']); ?></p>
            <p><strong>Resume:</strong> <a href="uploads/<?php echo htmlspecialchars($candidate['resume']); ?>" target="_blank">Download Resume</a></p>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'recruiter'): ?>
                <a href="#" onclick="redirect('schedule_interview.php?candidate_id=<?php echo $candidate_id; ?>')" class="btn">Schedule Interview</a>
            <?php endif; ?>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="4a36988a-bdfc-4270-88c4-a20de0877eea" artifact_version_id="19a37ac8-b7df-4f4e-88e8-5f55a8fba7de" title="search_jobs.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$location = isset($_GET['location']) ? mysqli_real_escape_string($conn, $_GET['location']) : '';
$job_type = isset($_GET['job_type']) ? mysqli_real_escape_string($conn, $_GET['job_type']) : '';
$query = "SELECT * FROM jobs WHERE title LIKE '%$search%'";
if ($location) {
    $query .= " AND location LIKE '%$location%'";
}
if ($job_type) {
    $query .= " AND job_type='$job_type'";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Jobs - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .search-form {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .form-group {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .form-group input, .form-group select {
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            flex: 1;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #4ade80;
        }
        .job-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .job-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .job-card:hover {
            transform: translateY(-5px);
        }
        .job-card h3 {
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        @media (max-width: 768px) {
            .form-group {
                flex-direction: column;
            }
            .container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Profile</a>
                <a href="#" onclick="redirect('logout.php')">Logout</a>
            <?php else: ?>
                <a href="#" onclick="redirect('login.php')">Login</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="container">
        <div class="search-form">
            <form method="GET">
                <div class="form-group">
                    <input type="text" name="search" placeholder="Search by job title or skill" value="<?php echo htmlspecialchars($search); ?>">
                    <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($location); ?>">
                    <select name="job_type">
                        <option value="">Job Type</option>
                        <option value="full-time" <?php if ($job_type == 'full-time') echo 'selected'; ?>>Full-Time</option>
                        <option value="part-time" <?php if ($job_type == 'part-time') echo 'selected'; ?>>Part-Time</option>
                        <option value="remote" <?php if ($job_type == 'remote') echo 'selected'; ?>>Remote</option>
                    </select>
                    <button type="submit" class="btn">Search</button>
                </div>
            </form>
        </div>
        <div class="job-grid">
            <?php while ($job = mysqli_fetch_assoc($result)): ?>
                <div class="job-card">
                    <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                    <p><?php echo htmlspecialchars($job['company']); ?> - <?php echo htmlspecialchars($job['location']); ?></p>
                    <p>$<?php echo htmlspecialchars($job['salary']); ?></p>
                    <a href="job_details.php?id=<?php echo $job['id']; ?>" class="btn">View Details</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="6b27a5f2-e4f0-458c-8f6f-d958ee481180" artifact_version_id="2562249a-1687-4aae-b930-2519de2ce894" title="schedule_interview.php" contentType="text/html">
<?php
session_start();
$conn = mysqli_connect("localhost", "up0ghncfmfakv", "vznwqmh2glra", "dbzkvgqh62jeg9");
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'recruiter') {
    echo "<script>redirect('login.php');</script>";
    exit;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $job_id = isset($_POST['job_id']) ? (int)$_POST['job_id'] : 0;
    $candidate_id = isset($_POST['candidate_id']) ? (int)$_POST['candidate_id'] : 0;
    $interview_time = mysqli_real_escape_string($conn, $_POST['interview_time']);
    mysqli_query($conn, "INSERT INTO interviews (job_id, candidate_id, interview_time) VALUES ('$job_id', '$candidate_id', '$interview_time')");
    echo "<script>alert('Interview scheduled!'); redirect('index.php');</script>";
}
$job_id = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
$candidate_id = isset($_GET['candidate_id']) ? (int)$_GET['candidate_id'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Interview - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
        }
        .navbar {
            background: #2d3748;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #68d391;
        }
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d3748;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2d3748;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 1rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            width: 100%;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn:hover {
            background: #4ade80;
        }
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <a href="index.php">Hiring Cafe</a>
        </div>
        <div>
            <a href="profile.php">Profile</a>
            <a href="#" onclick="redirect('logout.php')">Logout</a>
        </div>
    </div>
    <div class="container">
        <div class="form-container">
            <h2>Schedule Interview</h2>
            <form method="POST">
                <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                <input type="hidden" name="candidate_id" value="<?php echo $candidate_id; ?>">
                <div class="form-group">
                    <label for="interview_time">Interview Date & Time</label>
                    <input type="datetime-local" id="interview_time" name="interview_time" required>
                </div>
                <button type="submit" class="btn">Schedule</button>
            </form>
        </div>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>

<xaiArtifact artifact_id="ec8fb4d3-22ba-4c4c-bddb-eb6c623cce3c" artifact_version_id="77a10a6f-6b22-4cd0-8169-d3fa87f6e5fd" title="logout.php" contentType="text/html">
<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Hiring Cafe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #f4f7fb, #e2e8f0);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            text-align: center;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2d3748;
            margin-bottom: 1rem;
        }
        .btn {
            background: #68d391;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
        }
        .btn:hover {
            background: #4ade80;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Logged Out</h2>
        <p>You have been successfully logged out.</p>
        <a href="#" onclick="redirect('index.php')" class="btn">Return to Home</a>
    </div>
    <script>
        function redirect(url) {
            window.location.href = url;
        }
    </script>
</body>
</html>
</xaiArtifact>
