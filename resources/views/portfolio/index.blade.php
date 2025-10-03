<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sprite Product Website</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #e5f9e0;
      color: #333;
    }

    header {
      background-color: #000000ff;
      padding: 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      color: white;
    }

    .logo-title {
      display: flex;
      align-items: center;
    }

    .logo-title img {
      width: 50px;
      height: auto;
      margin-right: 15px;
    }

    nav {
      background-color: #000000ff;
      padding: 10px;
      text-align: center;
    }

    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
      font-weight: bold;
    }

    section {
      padding: 40px 20px;
    }

    #home {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: flex-start;
      gap: 40px;
    }

    .upload-container, .details-container {
      flex: 1;
      min-width: 300px;
    }

    .upload-container {
      text-align: center;
    }

    .upload-container img {
      max-width: 100%;
      max-height: 400px;
      margin-top: 20px;
      border: 2px solid #ccc;
      border-radius: 8px;
    }

    .details-container {
      padding-top: 20px;
    }

    .details-container h2 {
      margin-top: 0;
    }

    .details-container p {
      font-size: 18px;
      line-height: 1.6;
    }

    .product img {
      width: 800px;
      display: block;
      margin: 20px auto;
    }

   
    .testimonials {
      background-color: #f4f4f4;
    }

    .testimonial {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      margin: 20px auto;
      max-width: 700px;
      padding: 20px;
      background: white;
      border-left: 5px solid #00d400;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      border-radius: 8px;
    }

    .testimonial img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #00d400;
    }

    .testimonial-content {
      flex: 1;
    }

    .testimonial-content p {
      margin: 0 0 5px;
      font-size: 16px;
    }

    .testimonial-content strong {
      color: #00b300;
    }

    .contact-form {
      max-width: 500px;
      margin: auto;
      background: white;
      padding: 30px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .contact-form input, .contact-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .contact-form button {
      background-color: #00d400;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }

    .contact-form button:hover {
      background-color: #00b300;
    }

    footer {
      text-align: center;
      padding: 20px;
      background-color: #00d400;
      color: white;
    }
  </style>
</head>
<body>

  <header>
    <div class="logo-title">
      <img src="images/Sprite_Logo.svg.png" alt="Sprite Logo" />
      <div>
        <h1 style="margin: 0;">Welcome to Sprite!</h1>
        <p style="margin: 0;">Refreshing Lemon-Lime Soda</p>
      </div>
    </div>
  </header>

  <nav>
    <a href="#home">Home</a>
    <a href="#product">Product</a>
    <a href="#testimonials">Testimonials</a>
    <a href="#contact">Contact Us</a>
  </nav>

 
  <section id="home">
    <div class="upload-container">
      <img src="images/OIP.webp" alt="Sprite Bottle" />
    </div>
    <div class="details-container">
      <h2>About Sprite</h2>
      <p>
        Sprite is a crisp, clean lemon-lime soda that quenches your thirst with a refreshing burst of flavor. 
        Known for its bold taste and no caffeine, Sprite is the perfect choice for any occasion—whether you're relaxing at home 
        or staying energized on the go. Enjoy the bubbly and cool sensation of Sprite today!
      </p>
    </div>
  </section>

 
  <section id="product" class="product">
    <h2>Our Product</h2>
    <img src="images/SPRITE-12.jpg"  alt="Sprite Bottle" />
    <p>Sprite is made with 100% natural flavors and no caffeine. It's the perfect drink to quench your thirst any time of the day.</p>
  </section>
 
  <section id="testimonials" class="testimonials">
    <h2>What People Say</h2>

    <div class="testimonial">
      <img src="images/images.jpg" alt="Alex's photo" />
      <div class="testimonial-content">
        <p>"Sprite is my go-to drink during summer. So refreshing!"</p>
        <strong>- Alex</strong>
      </div>
    </div>

    <div class="testimonial">
      <img src="images/sprite1.avif" alt="Jamie's photo" />
      <div class="testimonial-content">
        <p>"I love how crisp and clean Sprite tastes. Can't get enough of it!"</p>
        <strong>- Jamie</strong>
      </div>
    </div>

    <div class="testimonial">
      <img src="images/SPRITE-12.jpg" alt="Taylor's photo" />
      <div class="testimonial-content">
        <p>"No caffeine and still delicious? Count me in!"</p>
        <strong>- Taylor</strong>
      </div>
    </div>
  </section>
 
  <section id="contact">
    <h2>Contact Us</h2>
    <form class="contact-form" onsubmit="return submitForm(event)">
      <input type="text" id="name" placeholder="Your Name" required />
      <input type="email" id="email" placeholder="Your Email" required />
      <textarea id="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>
    <div id="form-response" style="text-align:center; margin-top:20px; color: green;"></div>
  </section>

  <footer>
    <p>&copy; 2025 Sprite Inc. All rights reserved.</p>
  </footer>

  <script>
    function submitForm(event) {
      event.preventDefault();
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const message = document.getElementById('message').value.trim();

      if (name && email && message) {
        document.getElementById('form-response').innerText = "Thank you, " + name + "! We received your message.";
        document.querySelector('.contact-form').reset();
      } else {
        document.getElementById('form-response').innerText = "Please fill in all fields.";
      }

      return false;
    }
  </script>

</body>
</html>
