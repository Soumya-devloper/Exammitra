<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Exam Mitra</title>
    <link rel="icon" type="image/png" href="photos/Favicon1.png">
    <link rel="stylesheet" href="about.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<header>
    <div class="nav-bar">
        <div class="nav-logo-name">
            <div class="nav-logo">

            </div>
            <div class="nav-name">
                <B>exammitra</B>

            </div>

        </div>
        <div class="nav-reg-login">
            <div class="nav-login border">
                <a href="login.php">Login</a>

            </div>
            <div class="nav-reg border">
                <a href="signup.php">Sign Up</a>

            </div>
        </div>
    </div>
</header>
<br>
<u><h1>About Exam Mitra</h1></u>
<p>
    <br><b>Your Exam, Your Friend!</b><br><br>At Exam Mitra, we understand that preparing for exams can be challenging. That’s why we created a platform dedicated to helping students succeed with ease, confidence, and the right guidance.
<br><br>What We Offer: <br><br>📄 Previous Year Question Papers – Practice with real exam papers to boost confidence and improve performance. <br>📚 Books & Study Materials – Access carefully curated resources for all major exams in one place.
<br>🎓 Scholarship Information – Stay updated on the latest scholarships and educational opportunities.
<br>💡 Learning Tools & Tips – Enhance your study experience with guidance, strategies, and helpful resources.
<br><br>Our Mission
Our mission is to empower students with knowledge, tools, and confidence to achieve their academic goals. By providing a one-stop platform for all study needs, Exam Mitra makes exam preparation simpler, smarter, and more effective.
<br>With Exam Mitra by your side, studying becomes organized, preparation becomes strategic, and success becomes achievable.

<br><br><b>Exam Mitra – Your Exam, Your Friend! </b><br>
</p>
<!-- Inspired Teacher Section -->
<section class="teacher-section">
    <h2>Our Inspiration</h2>
    <div class="teacher-container">
        <img src="photos/rasmi mam.jpg" alt="Inspired Teacher">
        <div class="teacher-text">
            <h3>Our Respected Mentor, Rashmi Mam 🙏</h3>
            <br>
            <p>
                Exam Mitra is inspired by the dedication and passion of great teacher 
                who guide us  beyond classrooms. Their belief in accessible education 
                motivated us to build a platform where every student can learn, grow, 
                and succeed with confidence.
            </p>
        </div>
    </div>
</section>


<!-- Developers Section -->
<section class="developer-section">
    <h2>Meet The Developers</h2>

    <div class="developer-slider">
        <div class="developer-card active">
            <img src="photos/soumya developer.jpeg" alt="Developer 1">
            <h3>Soumyaranjan Sahoo</h3>
            <p>Full Stack Developer</p>
        </div>

        <div class="developer-card">
            <img src="photos/sameer.jpeg" alt="Developer 2">
            <h3>Sameer Rout</h3>
            <p>Designer</p>
        </div>

        <div class="developer-card">
            <img src="photos/subhendu.jpeg" alt="Developer 3">
            <h3>Subhendu Behera</h3>
            <p>Resource Management</p>
        </div>
        <div class="developer-card">
            <img src="photos/baau.jpeg" alt="Developer 3">
            <h3>Shuvankar Das</h3>
            <p>Tester</p>
        </div>
        <div class="developer-card">
            <img src="photos/sibananda.jpeg" alt="Developer 3">
            <h3>Sibananda Suar</h3>
            <p>Tester</p>
        </div>
    </div>
</section>


<script>
let cards = document.querySelectorAll(".developer-card");
let index = 0;

setInterval(() => {
    cards[index].classList.remove("active");
    index = (index + 1) % cards.length;
    cards[index].classList.add("active");
}, 5000); // 5 seconds gap
</script>

<footer>
  <div class="text-icons">
        <div class="foot-text"><p><b>Our Values: Your Trust,Our Priority</b></p><br></div>
      <div class="footer-icons">
        
         <div class="div-icon">
            <i class="fa-solid fa-book-open-reader"></i>
            <br>
            <p>Accessiblity</p>

         </div>
         <div class="div-icon">
            <i class="fa-solid fa-lightbulb"></i>
            <br>
            <p>Innovation</p>

         </div>
         <div class="div-icon">
            <i class="fa-solid fa-user-shield"></i>
            <br>
            <p> Support </p>
         </div>
         <div class="div-icon">
            <i class="fa-solid fa-star"></i>
            <br>
            <p>High-quality</p>

         </div>
     </div>
  </div>
</footer>
<footer>
  <p>© 2026 Exam Mitra. All Rights Reserved.</p>
  <p>Designed & Developed by Amulya Kumar Sahoo</p>
</footer>
</body>
</html>
    