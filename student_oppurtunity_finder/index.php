<?php
$opportunities = [
[
"title" => "National Scholarship",
"category" => "Scholarships",
"description" => "Explore financial assistance opportunities for eligible students.",
"eligibility" => "Eligibility depends on the scheme.",
"link" => "https://scholarships.gov.in/"
],
[
"title" => "Internship Opportunities",
"category" => "Internships",
"description" => "Discover internships to gain practical experience and skills.",
"eligibility" => "Check each internship's requirements.",
"link" => "https://internshala.com/"
],
[
"title" => "Online Learning Courses",
"category" => "Courses",
"description" => "Learn new subjects and develop useful career skills.",
"eligibility" => "Courses have different requirements.",
"link" => "https://swayam.gov.in/"
],
[
"title" => "AICTE Internship Portal",
"category" => "Internships",
"description" => "Explore internship opportunities listed on the AICTE portal.",
"eligibility" => "Check the individual listing.",
"link" => "https://internship.aicte-india.org/"
],
[
"title" => "SWAYAM Courses",
"category" => "Courses",
"description" => "Explore online courses from Indian educational institutions.",
"eligibility" => "Check course-specific details.",
"link" => "https://swayam.gov.in/"
],
[
"title" => "Scholarship Information",
"category" => "Scholarships",
"description" => "Find government scholarship information and application details.",
"eligibility" => "Check the official scheme guidelines.",
"link" => "https://scholarships.gov.in/"
]
];

$search = trim($_GET["search"] ?? "");
$category = $_GET["category"] ?? "All";

$filtered = array_filter($opportunities, function ($item) use ($search, $category) {
$matchesSearch = $search === "" ||
stripos($item["title"], $search) !== false ||
stripos($item["description"], $search) !== false ||
stripos($item["category"], $search) !== false;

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
<title>Student Opportunity Finder</title>

<style>
* {
box-sizing: border-box;
margin: 0;
padding: 0;
}

body {
font-family: Arial, sans-serif;
background: #f7f7fc;
color: #25233b;
line-height: 1.6;
}

nav {
background: white;
padding: 18px 7%;
display: flex;
justify-content: space-between;
align-items: center;
flex-wrap: wrap;
gap: 15px;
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
margin-left: 18px;
font-size: 14px;
}

nav a:hover {
color: #6638c4;
}

.hero {
padding: 60px 7%;
background: linear-gradient(120deg, #5630b5, #8962e8);
color: white;
text-align: center;
}

.hero h1 {
font-size: clamp(30px, 5vw, 46px);
margin-bottom: 15px;
}

.hero p {
max-width: 650px;
margin: auto;
color: #f0eaff;
}

.search-box {
max-width: 650px;
margin: 28px auto 0;
display: flex;
gap: 10px;
flex-wrap: wrap;
}

.search-box input,
.search-box select {
flex: 1;
min-width: 150px;
padding: 14px;
border: none;
border-radius: 8px;
font-size: 15px;
}

button, .button {
display: inline-block;
border: none;
background: #ffcf70;
color: #302044;
padding: 13px 22px;
border-radius: 8px;
font-weight: bold;
cursor: pointer;
text-decoration: none;
}

button:hover, .button:hover {
opacity: 0.88;
}

section {
padding: 55px 7%;
}

.section-heading {
text-align: center;
margin-bottom: 30px;
}

.section-heading h2 {
font-size: 29px;
margin-bottom: 8px;
}

.section-heading p {
color: #77738a;
}

.categories, .opportunities {
display: grid;
grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
gap: 22px;
}

.category-card, .opportunity-card {
background: white;
padding: 25px;
border-radius: 14px;
box-shadow: 0 5px 22px #25233b0a;
border: 1px solid #ece9f5;
}

.category-card {
text-align: center;
cursor: pointer;
text-decoration: none;
color: inherit;
transition: transform 0.2s;
}

.category-card:hover {
transform: translateY(-4px);
}

.category-icon {
font-size: 38px;
margin-bottom: 10px;
}

.category-card h3 {
margin-bottom: 8px;
}

.category-card p, .opportunity-card p {
color: #77738a;
font-size: 14px;
}

.opportunity-card {
display: flex;
flex-direction: column;
align-items: flex-start;
}

.tag {
display: inline-block;
background: #eee8ff;
color: #6039b6;
padding: 5px 10px;
border-radius: 20px;
font-size: 12px;
margin-bottom: 15px;
}

.opportunity-card h3 {
margin-bottom: 10px;
}

.opportunity-card .eligibility {
margin-top: 12px;
font-size: 13px;
}

.opportunity-card .button {
margin-top: 18px;
background: #6638c4;
color: white;
}

.empty {
grid-column: 1 / -1;
text-align: center;
padding: 35px;
background: white;
border-radius: 12px;
}

.about {
background: #eee9ff;
text-align: center;
}

.about p {
max-width: 750px;
margin: 12px auto;
color: #615b76;
}

footer {
background: #211a37;
color: white;
text-align: center;
padding: 25px;
font-size: 14px;
}

@media (max-width: 600px) {
nav {
justify-content: center;
}

nav a {
margin: 0 7px;
}

.hero {
padding: 55px 5%;
}

section {
padding: 40px 5%;
}
}
</style>
</head>

<body>

<nav>
<div class="logo">StudentFinder</div>
<div>
<a href="index.php">Home</a>
<a href="#categories">Categories</a>
<a href="#opportunities">Opportunities</a>
<a href="#about">About</a>
<a href="ai_assistant.php">AI Assistant</a>
<a href="register.php">Register</a>
<a href="login.php">Login</a>
</div>
</nav>

<header class="hero">
<h1>Discover Your Next Opportunity</h1>
<p>
Find scholarships, internships and online courses
to support your education and future career.
</p>

<form class="search-box" action="index.php" method="GET">
<input
type="search"
name="search"
placeholder="Search Scholarships,internships..."
value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
>

<select name="category">
<?php
$categories = ["All", "Scholarships", "Internships", "Courses"];
foreach ($categories as $cat):
?>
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

<section id="categories">
<div class="section-heading">
<h2>Explore Categories</h2>
<p>Choose the opportunity that matches your goals.</p>
</div>

<div class="categories">
<a class="category-card" href="index.php?category=Scholarships#opportunities">
<div class="category-icon">🎓</div>
<h3>Scholarships</h3>
<p>Explore financial support for your education.</p>
</a>

<a class="category-card" href="index.php?category=Internships#opportunities">
<div class="category-icon">💼</div>
<h3>Internships</h3>
<p>Discover opportunities to gain experience.</p>
</a>

<a class="category-card" href="index.php?category=Courses#opportunities">
<div class="category-icon">📚</div>
<h3>Courses</h3>
<p>Learn new skills and expand your knowledge.</p>
</a>
</div>
</section>

<section id="opportunities">
<div class="section-heading">
<h2>Available Opportunities</h2>
<p>Explore these starting points and check the official details.</p>
</div>

<div class="opportunities">
<?php if (count($filtered) > 0): ?>
<?php foreach ($filtered as $item): ?>
<article class="opportunity-card">
<span class="tag">
<?php echo htmlspecialchars($item["category"]); ?>
</span>

<h3>
<?php echo htmlspecialchars($item["title"]); ?>
</h3>

<p>
<?php echo htmlspecialchars($item["description"]); ?>
</p>

<p class="eligibility">
<?php echo htmlspecialchars($item["eligibility"]); ?>
</p>

<a
class="button"
href="<?php echo htmlspecialchars($item["link"], ENT_QUOTES, 'UTF-8'); ?>"
target="_blank"
rel="noopener noreferrer"
>
View Details →
</a>
</article>
<?php endforeach; ?>
<?php else: ?>
<div class="empty">
<h3>No opportunities found</h3>
<p>Try another search term or select a different category.</p>
<br>
<a class="button" href="index.php">Show All</a>
</div>
<?php endif; ?>
</div>
</section>

<section class="about" id="about">
<h2>About StudentFinder</h2>
<p>
StudentFinder aims to make it easier for students to discover
educational opportunities in one place. Always check the official
website for eligibility, deadlines and application requirements.
</p>
</section>

<footer>
<p>© <?php echo date("Y"); ?> StudentFinder. Built for students.</p>
</footer>


</body>
</html>