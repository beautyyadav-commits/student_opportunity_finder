<?php
$opportunities = [
    [
        "title" => "National Scholarship Portal",
        "category" => "Scholarships",
        "description" => "Explore government scholarship schemes and check eligibility requirements.",
        "url" => "https://scholarships.gov.in/"
    ],
    [
        "title" => "Internship Opportunities",
        "category" => "Internships",
        "description" => "Explore internships and gain practical work experience.",
        "url" => "https://internshala.com/"
    ],
    [
        "title" => "SWAYAM Online Courses",
        "category" => "Courses",
        "description" => "Discover online courses from Indian educational institutions.",
        "url" => "https://swayam.gov.in/"
    ],
    [
        "title" => "AICTE Internship Portal",
        "category" => "Internships",
        "description" => "Explore internship listings and review their requirements.",
        "url" => "https://internship.aicte-india.org/"
    ],
    [
        "title" => "Online Learning",
        "category" => "Courses",
        "description" => "Find courses to develop knowledge and career skills.",
        "url" => "https://swayam.gov.in/"
    ],
    [
        "title" => "Scholarship Information",
        "category" => "Scholarships",
        "description" => "Check official scholarship details, deadlines, and eligibility.",
        "url" => "https://scholarships.gov.in/"
    ]
];

$search = trim($_GET["search"] ?? "");
$category = $_GET["category"] ?? "All";

$filtered = array_filter($opportunities, function ($item) use ($search, $category) {
    $matchesSearch = $search === "" ||
        stripos($item["title"], $search) !== false ||
        stripos($item["description"], $search) !== false;

    $matchesCategory = $category === "All" ||
        $item["category"] === $category;

    return $matchesSearch && $matchesCategory;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Explore Opportunities | StudentFinder</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f7fc;
            color: #29243e;
        }

        nav {
            background: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 2px 12px #25233b0d;
        }

        .logo {
            color: #6638c4;
            font-size: 22px;
            font-weight: bold;
        }

        nav a {
            color: #45415b;
            text-decoration: none;
            margin-left: 14px;
        }

        header {
            background: linear-gradient(120deg, #5630b5, #8962e8);
            color: white;
            text-align: center;
            padding: 55px 7%;
        }

        header h1 { font-size: 36px; }

        header p { color: #f0eaff; }

        form {
            max-width: 750px;
            margin: 25px auto 0;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        input, select {
            flex: 1;
            min-width: 150px;
            padding: 13px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
        }

        button, .button {
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            background: #6638c4;
            color: white;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        form button {
            background: #ffcf70;
            color: #302044;
        }

        main { padding: 45px 7%; }

        .heading {
            text-align: center;
            margin-bottom: 28px;
        }

        .heading p { color: #77738a; }
.grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid #ece9f5;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 5px 22px #25233b0a;
        }

        .tag {
            display: inline-block;
            padding: 5px 10px;
            background: #eee8ff;
            color: #6039b6;
            border-radius: 20px;
            font-size: 12px;
        }

        .card p {
            color: #77738a;
            font-size: 14px;
            line-height: 1.6;
        }

        .card .button {
            display: inline-block;
            margin-top: 10px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 12px;
        }

        footer {
            background: #211a37;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media (max-width: 600px) {
            nav { justify-content: center; }
            header h1 { font-size: 29px; }
    @media (max-width: 600px) {
nav {
flex-direction: column;
gap: 12px;
padding: 15px;
}

nav a {
display: inline-block;
margin: 5px;
}

.grid {
grid-template-columns: 1fr;
gap: 15px;
}

.card {
width: 100%;
box-sizing: border-box;
}

.container {
padding: 15px;
}

.button {
max-width: 100%;
box-sizing: border-box;
}
}    }
    </style>
</head>
<body>

<nav>
    <div class="logo">StudentFinder</div>
    <div>
        <a href="index.php">Home</a>
        <a href="opportunities.php">Opportunities</a>
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
    </div>
</nav>

<header>
    <h1>Explore Opportunities</h1>
    <p>Find scholarships, internships and courses for your future.</p>

    <form action="opportunities.php" method="GET">
        <input
            type="search"
            name="search"
            placeholder="Search opportunities..."
            value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
        >

        <select name="category">
            <?php foreach (["All", "Scholarships", "Internships", "Courses"] as $cat): ?>
                <option
                    value="<?php echo htmlspecialchars($cat); ?>"
                    <?php echo $category === $cat ? "selected" : ""; ?>
                >
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Search</button>
    </form>
</header>

<main>
    <div class="heading">
        <h2>Find Your Next Opportunity</h2>
        <p>Review each official listing for eligibility and application deadlines.</p>
    </div>

    <div class="grid">
        <?php if (count($filtered) > 0): ?>
            <?php foreach ($filtered as $item): ?>
                <article class="card">
                    <span class="tag">
                        <?php echo htmlspecialchars($item["category"]); ?>
                    </span>

                    <h3><?php echo htmlspecialchars($item["title"]); ?></h3>

                    <p><?php echo htmlspecialchars($item["description"]); ?></p>

                    <a
                        class="button"
                        href="<?php echo htmlspecialchars($item["url"], ENT_QUOTES, 'UTF-8'); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        View Details →
                    </a>
                    <form action="save_opportunity.php" method="POST">
<input
type="hidden"
name="opportunity_title"
value="<?php echo htmlspecialchars($item["title"], ENT_QUOTES, 'UTF-8'); ?>"
>

<input
type="hidden"
name="opportunity_link"
value="<?php echo htmlspecialchars($item["url"], ENT_QUOTES, 'UTF-8'); ?>"
>

<button type="submit" class="button">
Save Opportunity
</button>
</form>

                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty">
                <h3>No matching opportunities found.</h3>
                <p>Try another search or choose a different category.</p>
                <a class="button" href="opportunities.php">Show All</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>StudentFinder — Discover opportunities for your future.</p>
</footer>

</body>
</html>
