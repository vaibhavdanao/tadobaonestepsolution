<!-- Welcome Banner -->
<!-- Welcome Section -->
<!-- Welcome Section -->
<div class="welcome-banner">
  <h1 class="welcome-heading">Welcome to <br>Tadoba One Step Solution</h1>
  <div class="welcome-buttons">
    <a href="#resorts" class="btn btn-success">Book Tadoba Stay</a>
    <a href="#portfolio" class="btn btn-primary">Order Organic Product</a>
    <a href="#services" class="btn btn-warning">Select Package</a>
    <a onclick="document.getElementById('safariFormModal').style.display='block'" class="btn btn-danger">Book Safari With Us</a>
  </div>
</div>

<!-- Small Slider in Bottom-Right Corner -->
<div class="corner-slider">
  <div class="corner-track">
    <img src="slider/new1.webp" alt="slide1">
    <img src="slider/new2.webp" alt="slide2">
    <img src="slider/slider7.webp" alt="slide3">
    <img src="slider/slide5.webp" alt="slide4">
    <img src="slider/slider4.webp" alt="slide5">
    <img src="slider/slider1.webp" alt="slide6">
    <img src="slider/slider8.webp" alt="slide7">
  </div>
</div>

<!-- Styles -->
<style>
/* Welcome Section */
.welcome-banner {
  text-align: center;
  padding: 100px 20px 50px;
  background: linear-gradient(to right, #004d40, #00695c);
  color: #fff;
  position: relative;
  overflow: hidden;
}
.welcome-heading {
  font-size: 48px;
  font-weight: bold;
  animation: slideDown 1.2s ease-out;
  margin-bottom: 30px;
}
@keyframes slideDown {
  from { transform: translateY(-80px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}
.welcome-buttons {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
}
.welcome-buttons .btn {
  padding: 10px 20px;
  font-size: 16px;
  font-weight: 500;
  border-radius: 30px;
  transition: all 0.3s ease;
}
.welcome-buttons .btn:hover {
  transform: scale(1.08);
}

/* Corner Mini Slider */
.corner-slider {
  position: absolute;
  top: 80px;
  right: 0px;
  width: 320px;
  height: 100px;
  overflow: hidden;
  z-index: 1000;
  background:  #00695c;
  border-radius: 14px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.2);
  padding: 8px;
}

.corner-track {
  display: flex;
  gap: 8px;
  animation: scrollRight 10s linear infinite;
}

.corner-track img {
  width: 90px;
  height: 90px;
  object-fit: cover;
  border-radius: 12px;
  border: 2px solid #ccc;
  transition: transform 0.3s ease;
}

.corner-track img:hover {
  transform: scale(1.08);
}

@keyframes scrollRight {
  0% { transform: translateX(0); }
  50% { transform: translateX(-220px); }
  100% { transform: translateX(0); }
}

/* Responsive for mobile */
@media screen and (max-width: 768px) {
  .welcome-heading {
    margin-top:5px;
    font-size: 32px;
  }

  .corner-slider {
    width: 100%;
    height: 70px;
    right: 0px;
    bottom: 10px;
    padding: 6px;
  }

  .corner-track img {
    width: 60px;
    height: 60px;
  }

  .welcome-buttons .btn {
    font-size: 14px;
    padding: 8px 16px;
  }
}
</style>
