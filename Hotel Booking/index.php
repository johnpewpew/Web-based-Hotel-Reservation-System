<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lexus Hotel Dagupan</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="/cisco1.0/cisco1P.css">
  <link rel="stylesheet" href="/cisco1.0/cisco2P.css">
  <link rel="stylesheet" href="/cisco1.0/cisco3P.css">
  <link rel="stylesheet" href="/cisco1.0/cisco4P.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <!-- header nav -->
  <header>
    <nav class="navbar">
      <div class="logo">DAGUPAN</div>
      <ul class="nav-links">
        <li><a href="#" class="active">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact Us</a></li>
      </ul>
    </nav>
  </header>
  <!-- Booking box -->
  <main>
    <section class="hero">
      <img src="/asset/back.jpg" alt="Hotel Image" class="hero-img">
    </section>

    <!-- Moved outside -->
    <div class="booking-box">
      <div class="booking-item">
        <i class="fa-solid fa-calendar-days"></i>
        <div>
          <span class="label">Check In</span>
          <span class="value">Sun, Aug 10</span>
        </div>
      </div>

      <div class="divider"></div>

      <div class="booking-item">
        <i class="fa-solid fa-calendar-days"></i>
        <div>
          <span class="label">Check Out</span>
          <span class="value">Mon, Aug 11</span>
        </div>
      </div>

      <div class="divider"></div>

      <div class="booking-item">
        <i class="fa-solid fa-user-group"></i>
        <div>
          <span class="label">Rooms/Guests</span>
          <span class="value">1 Room, 2 Guests</span>
        </div>
      </div>

      <button class="search-btn">
        <i class="fa-solid fa-magnifying-glass"></i>
      </button>
    </div>

  </main>

  <!-- recommendation -->
  <h2>Recommendation</h2>

  <!-- Tabs -->
  <div class="tabs">
    <div class="tab active">Standard Room</div>
    <div class="tab">Deluxe Room</div>
    <div class="tab">Executive Room</div>
    <div class="tab">Family Suite</div>
    <div class="tab">Premier Suite</div>
  </div>

  <div class="room-grid">
    <?php
    $rooms = [
      [
        "image" => "/asset/standard/room1.jpg",
        "title" => "Lexus Room",
        "desc" => "Good for two people, Aircon fresh",
        "rating" => 4.83,
        "price" => "₱2,500"
      ],
      [
        "image" => "/asset/standard/room2.jpg",
        "title" => "Deluxe Comfort",
        "desc" => "Spacious, with ocean view and breakfast",
        "rating" => 4.75,
        "price" => "₱3,800"
      ],
      [
        "image" => "/asset/standard/room3.jpg",
        "title" => "Executive Suite",
        "desc" => "Includes work desk, lounge access",
        "rating" => 4.91,
        "price" => "₱4,200"
      ],
      [
        "image" => "/asset/standard/room4.jpg",
        "title" => "Family Room",
        "desc" => "Ideal for families with kids",
        "rating" => 4.67,
        "price" => "₱3,000"
      ],
      [
        "image" => "/asset/standard/room1.jpg",
        "title" => "Lexus Room",
        "desc" => "Good for two people, Aircon fresh",
        "rating" => 4.83,
        "price" => "₱2,500"
      ],
      [
        "image" => "/asset/standard/room2.jpg",
        "title" => "Deluxe Comfort",
        "desc" => "Spacious, with ocean view and breakfast",
        "rating" => 4.75,
        "price" => "₱3,800"
      ],
      [
        "image" => "/asset/standard/room3.jpg",
        "title" => "Executive Suite",
        "desc" => "Includes work desk, lounge access",
        "rating" => 4.91,
        "price" => "₱4,200"
      ],
      [
        "image" => "/asset/standard/room4.jpg",
        "title" => "Family Room",
        "desc" => "Ideal for families with kids",
        "rating" => 4.67,
        "price" => "₱3,000"
      ],
      [
        "image" => "/asset/standard/room1.jpg",
        "title" => "Lexus Room",
        "desc" => "Good for two people, Aircon fresh",
        "rating" => 4.83,
        "price" => "₱2,500"
      ],

    ];

    foreach ($rooms as $room) {
      echo '
    <div class="room-card">
      <img src="' . htmlspecialchars($room['image']) . '" alt="' . htmlspecialchars($room['title']) . '" class="hero-img">
      <div class="room-info">
        <div class="room-header">
          <div class="room-title">' . htmlspecialchars($room['title']) . '</div>
          <div class="rating"><i class="fa-solid fa-star"></i> ' . number_format($room['rating'], 2) . '</div>
        </div>
        <div class="room-desc">' . htmlspecialchars($room['desc']) . '</div>
        <div class="room-footer">
          <div class="room-price">Price: ' . htmlspecialchars($room['price']) . '</div>
          <button class="book-btn">Book Now</button>
        </div>
      </div>
    </div>';
    }
    ?>
  </div>



  <!-- about -->
  <section id="about">
    <div class="about-content">
      <h1 class="about-title">About Us</h1>
      <div class="hotel-name">LEXUS DAGUPAN HOTEL</div>
      <div class="hotel-description">
        <p>Welcome to Lexus Hotel, your home of comfort and<br />
          elegance in the heart of Dagupan City.</p>
        <p>Nestled in the vibrant and culturally rich city of Dagupan,<br />
          Lexus Hotel offers a unique blend of modern luxury and<br />
          local charm. Whether you're traveling for business,<br />
          leisure, or a family getaway, our hotel provides a warm<br />
          and inviting atmosphere designed to make your stay<br />
          truly memorable.</p>
        <p>From our on-site restaurant offering delicious<br />
          Pangasinan-inspired cuisine to our versatile function<br />
          rooms for events and conferences, we cater to all your<br />
          needs under one roof.</p>
      </div>
    </div>

    <div class="about-image-wrapper">
      <div class="about-image">
        <img src="/asset/back.jpg" alt="Lexus Dagupan Hotel">
      </div>
    </div>
  </section>

  <!-- about -->

  <section class="hotel-overview">
    <div class="container">
      <h1 class="heading">Welcome to Lexus Dagupan Hotel</h1>

      <div class="features-group">
        <div class="feature-box">
          <h2 class="feature-title">Pangasinan-Inspired Cuisine</h2>
          <p class="feature-description">
            Indulge in the flavors of Pangasinan at our on-site restaurant, where every dish is crafted to delight your senses with regional authenticity and warmth.
          </p>
        </div>

        <div class="feature-box">
          <h2 class="feature-title">Elegant Event Spaces</h2>
          <p class="feature-description">
            From intimate gatherings to large-scale conferences, our versatile function rooms offer the perfect setting for events of every kind and size.
          </p>
        </div>

        <div class="feature-box">
          <h2 class="feature-title">Everything Under One Roof</h2>
          <p class="feature-description">
            Whether dining, celebrating, or relaxing — experience seamless hospitality and comfort with all your needs met conveniently in one location.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- contact -->

  <div class="contact-container">
        <div class="contact-item">
            <div class="contact-label">Email</div>
            <div class="contact-info">
                <?php
                $email = "LeousDagapanHotel@gmail.com";
                echo '<a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a>';
                ?>
            </div>
        </div>
        
        <div class="contact-item">
            <div class="contact-label">Phone</div>
            <div class="contact-info">
                <?php
                $phone = "+09238592724";
                echo '<a href="tel:' . htmlspecialchars($phone) . '">' . htmlspecialchars($phone) . '</a>';
                ?>
            </div>
        </div>
        
        <div class="contact-item">
            <div class="contact-label">Visit our website</div>
            <div class="contact-info">
                <?php
                $website = "LeousDagapanHotel.com";
                // Note: Added https:// to ensure it works as a link
                echo '<a href="https://' . htmlspecialchars($website) . '" target="_blank">' . htmlspecialchars($website) . '</a>';
                ?>
            </div>
        </div>
    </div>

</body>

</html>