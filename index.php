<?php
   session_start();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TFI-ABHIMANI</title>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="./css/style1.css">

    <!-- Font Awesome Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>

    <!-- Box Icons Link -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>

    <!----------- Navbar --------------->
    <nav class="navbar">
        <div class="logo">
            <h1>TFI BLOGS</h1>
        </div>
        <div class="menu_open">
            <i class='bx bx-menu'></i>
        </div>
        <ul class="links">
            <div class="menu_close">
                <i class='bx bx-x'></i>
            </div>
            <li><a href="#Home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#Blogs">Blogs</a></li>
            <?php if(isset($_SESSION["id"])): ?>
                <li><a href="">Create a Blog</a></li>
                <li><a href="./logout.php">Logout</a></li>            
            <?php else: ?>
                <li><a href="./login.php">Login</a></li>
            <?php endif; ?>


        </ul>
    </nav> 


    <!----------------------- Home section ---------------->
    <div  id="Home"        class="slide-container">
        <div class="slide">
            <img src="./images/nbk2.jpg" alt="">
            <div class="caption">UPCOMING CINEMA-1</div>
        </div>
        <div class="slide">
            <img src="./images/ntr.jpeg" alt="">
            <div class="caption">UPCOMING CINEMA-2</div>
        </div>
        <div class="slide">
            <img src="./images/pbs.jpeg" alt="">
            <div class="caption">UPCOMING CINEMA-3</div>
        </div>
        <div class="slide">
            <img src="./images/ans.jpeg" alt="">
            <div class="caption">UPCOMING CINEMA-4</div>
        </div>
        <span class="arrow prev" onclick="controller(-1)">&#10094;</span>
        <span class="arrow next" onclick="controller(1)">&#10095;</span>
    </div>


      
      <!-- About Section -->
<section class="about-section" id="about">
  <div class="container about-container">
    <div class="about-image">
      <img src="./images/bharath.jpg" alt="About Photo">
    </div>
    <div class="about-content">
      <h2>About The Blog Hub</h2>
      <p>
        Welcome to The Blog Hub, your ultimate destination for insightful articles and engaging stories. Our team is passionate about bringing you the latest trends, helpful guides, and creative ideas from various domains.
      </p>
      <p class="more-text" style="display:none;">
        Whether you're here to learn, get inspired, or share your voice, we strive to provide content that resonates with you. Join our community and explore a world of knowledge and inspiration.
      </p>
      <a href="#" class="read-more-btn" onclick="toggleReadMore(event)">Read More</a>
      <div class="social-icons">
        <a href="#" target="_blank" aria-label="GitHub"><i class="fab fa-github"></i></a>
        <a href="#" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
  </div>
</section>

    <!--------- Blogs Section ----------->
     <!-- Blogs Section Without Bootstrap -->
<section id="Blogs" class="blogs-container">
  <h2 class="blogs-heading">Blogs</h2>
  <!-- Blog Card 1 -->
  <div class="blog-card">
    <img src="./images/img1.jpg" alt="Whispers of Sakura Lake" />
    <div class="blog-content">
      <h3>Whispers of Sakura Lake</h3>
      <p>Blog by: Demo Author</p>
      <p>Posted on: 26-09-2025</p>
      <a href="" class="btn">Read More</a>
    </div>
  </div>

  <!-- Blog Card 2 -->
  <div class="blog-card">
    <img src="./images/nbk2.jpg" alt="Painted Spirits" />
    <div class="blog-content">
      <h3>Painted Spirits</h3>
      <p>Blog by: Demo Author</p>
      <p>Posted on: 20-09-2025</p>
      <a href="" class="btn">Read More</a>
    </div>
  </div>

  <!-- Blog Card 3 -->
  <div class="blog-card">
    <img src="./images/img1.jpg" alt="Sunrise Sky Realms" />
    <div class="blog-content">
      <h3>Sunrise Sky Realms</h3>
      <p>Blog by: Demo Author</p>
      <p>Posted on: 15-09-2025</p>
      <a href="" class="btn">Read More</a>
    </div>
  </div>

  <!-- Blog Card 4 -->
  <div class="blog-card">
    <img src="./images/img1.jpg" alt="Moonlit Dreamscape" />
    <div class="blog-content">
      <h3>Moonlit Dreamscape</h3>
      <p>Blog by: Demo Author</p>
      <p>Posted on: 10-09-2025</p>
      <a href="" class="btn">Read More</a>
    </div>
  </div>

  <div class="blog-card">
    <img src="./images/img1.jpg" alt="Moonlit Dreamscape" />
    <div class="blog-content">
      <h3>Moonlit Dreamscape</h3>
      <p>Blog by: Demo Author</p>
      <p>Posted on: 10-09-2025</p>
      <a href="" class="btn">Read More</a>
    </div>
  </div>

   <div class="blog-card">
    <img src="./images/img1.jpg" alt="Moonlit Dreamscape" />
    <div class="blog-content">
      <h3>Moonlit Dreamscape</h3>
      <p>Blog by: Demo Author</p>
      <p>Posted on: 10-09-2025</p>
      <a href="" class="btn">Read More</a>
    </div>
  </div>
</section>


    <!---------- Footer -------------->
   <footer>
    <div class="footer">
      <div class="col1">
        <h3>Useful Links</h3>
        <a href="#Home" class="footer-link">Home</a>
        <a href="#about" class="footer-link">About</a>
        <a href="#Blogs" class="footer-link">Blogs</a>
        <a href="#trainers" class="footer-link">Login</a>
        <a href="#contact" class="footer-link">Log out</a>
      </div>
      <div class="col2">
        <h3>Newsletter</h3>
        <form>
          <input type="email" placeholder="Your Email Address" required />
          <br />
          <button type="submit">Subscribe Now</button>
        </form>
      </div>
      <div class="col3">
        <h3>Contact</h3>
        <p>URAVAKONDA,TFI_ABHIMANI,<br />ANDHRA PRADESH, India</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>
  </footer>


    <!-- Custom JS -->
    <script src="./js/script.js"></script> 

</body>

</html>




   


























