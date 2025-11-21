<!DOCTYPE html>
<html>
<head>
<title></title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="main.css">
</head>
<body>
<header><b>Online Paying Guest Accommodation</b></header>

<div class="topnav" id="myTopnav">
  <div class="dropdown">
    <a href="#" class="dropbtn">Buy &#9662;</a>
    <div class="dropdown-content">
      <table class="dropdowntable">
        <tr>
            <th>Properties in Mumbai</th>
            <th>Featured collections</th>
        </tr>
        <tr>
            <td><a href="Buy Flats.html">56K+ Flats</a></td>
            <td><a href="Buy Owner Properties.html">12K+ Owner Properties</a></td>
        </tr>
        <tr>
            <td><a href="Buy House and Villa.html">1K+ House and Villa</a></td>
            <td><a href="Buy Verified Properties.html">4K+ Verified Properties</a></td>
        </tr>
    </table>
    </div>
  </div>
  <div class="dropdown">
    <a href="#" class="dropbtn">Rent &#9662;</a>
    <div class="dropdown-content">
      <table class="dropdowntable">
        <tr>
          <th>Properties in Mumbai</th>
          <th>Featured collections</th>
        <tr>
          <td><a href="Rent Flats.html">56K+ Flats</a></td>
          <td><a href="Rent Owner Properties.html">12K+ Owner Properties</a></td>
        </tr>
        <tr>
          <td><a href="Rent House and Villa.html">1K+ House and Villa</a></td>
          <td><a href="Rent Verified Properties.html">4K+ Verified Properties</a></td>
        </tr>
    </table>
    </div>
  </div>
  <div class="dropdown">
    <a href="#" class="dropbtn">Sell &#9662;</a>
    <div class="dropdown-content">
      <a href="Post Your Property.html">Post Property</a>
      <a href="Sell or Rent Ad Packages.html">Sell/Rent Ad Packages</a>
    </div>
  </div>
  <div class="dropdown">
    <a href="#" class="dropbtn">Service &#9662;</a>
    <div class="dropdown-content">
      <a href="Rent Agreement.html">Rent Agreement</a>
      <a href="Generate Rent Receipt.html">Generate Rent Receipt</a>
      <a href="Movers and Packers.html">Movers and Packers</a>
    </div>
  </div>
  <?php
session_start();
if (isset($_SESSION['username'])) {
    echo '<a href="logout.php">Logout</a>';
} else {
    echo '<a href="Login.html">Login</a>';
}
?>
</div>

<div class="container">
  <div class="box">
    <div class="image-slider">
      <div class="image">
        <img src="image.jpg" alt="Example Image 1" width="350px" height="350px">
        <button class="prev-btn"><</button>
        <button class="next-btn">></button>
      </div>
    </div>
      <div class="content">
        <h3>Rs. 9,000 Onwards</h3>
        <h3>Cosmos Living PG/Paying Guest in Andheri East</h3>
        <table class="contenttable">
          <tr>
            <th>Deposit Amount</th>
            <th>Maintenance</th>
            <th>Notice Period</th>
            <th>Electricity Charges</th>
          </tr>
          <tr>
            <td>Rs 18,000</td>
            <td>-</td>
            <td>1 month</td>
            <td>-</td>
          </tr>
          <tr>
            <th>Food Availability</th>
            <th>AC Rooms</th>
            <th>Parking</th>
            <th>Power Backup</th>
          </tr>
          <tr>
            <td>-</td>
            <td>Available</td>
            <td>Available</td>
            <td>Available</td>
            <tr>
              <th>Available for</th>
              <th>Preffered Tenants</th>
              <th>Total Number of Beds</th>
              <th>Operating Since</th>
            </tr>
            <tr>
              <td>Girls and Boys</td>
              <td>All</td>
              <td>300</td>
              <td>2013</td>
          </tr>
        </table>
        <button class="map-btn" onclick="window.open('https://www.google.com/maps/place/Paying+Guest+Andheri/@19.1197207,72.8393839,21z/data=!4m7!3m6!1s0x3be7c9a7187b32bb:0x37b57d18d6e538f9!4b1!8m2!3d19.1197125!4d72.8394051!16s%2Fg%2F11ckkwtzrb?entry=ttu', '_blank')">View on map</button>
        <a href="Cosmos PG.html" class="phone-btn" style="margin-top: 43px;">Enter Your Details</a>
      </div>
  </div>
</div>

<div class="container">
  <div class="box">
    <div class="image-slider">
      <div class="image2">
          <img src="image2.jpg" alt="Example Image" width="350px" height="350px">
        <button class="prev-btn2"><</button>
        <button class="next-btn2">></button>
      </div>
      </div>
      <div class="content">
        <h3>Rs. 6,000 Onwards</h3>
        <h3> No Broker PG/Paying Guest in Andheri East</h3>
        <table class="contenttable">
          <tr>
            <th>Deposit Amount</th>
            <th>Maintenance</th>
            <th>Notice Period</th>
            <th>Electricity Charges</th>
          </tr>
          <tr>
            <td>Rs 6,000</td>
            <td>-</td>
            <td>1 month</td>
            <td>-</td>
          </tr>
          <tr>
            <th>Food Availability</th>
            <th>AC Rooms</th>
            <th>Parking</th>
            <th>Power Backup</th>
          </tr>
          <tr>
            <td>-</td>
            <td>Available</td>
            <td>-</td>
            <td>Available</td>
            <tr>
              <th>Available for</th>
              <th>Preffered Tenants</th>
              <th>Total Number of Beds</th>
              <th>Operating Since</th>
            </tr>
            <tr>
              <td>Girls and Boys</td>
              <td>All</td>
              <td>165</td>
              <td>2012</td>
          </tr>
        </table>
        <button class="map-btn2" onclick="window.open('https://www.google.com/maps/place/No+Brokerage+PG+-+Paying+Guest+Accommodations+in+Andheri+East/@19.1202171,72.8510969,19z/data=!3m1!4b1!4m6!3m5!1s0x3be7c99c0c60813b:0xa598b21b0d7ef929!8m2!3d19.1202158!4d72.8517406!16s%2Fg%2F11ghlwr0hc?entry=ttu')">View on map</button>
        <a href="No Broker PG.html" class="phone-btn2" style="margin-top: 42px;">Enter Your Details</a>
      </div>
  </div>
</div>

<div class="container">
  <div class="box">
      <div class="image3">
        <div class="image-slider">
          <img src="image3.jpg" alt="Example Image" width="350px" height="350px">
          <button class="prev-btn3"><</button>
          <button class="next-btn3">></button>
      </div>
      </div>
      <div class="content">
        <h3>Rs. 9,500 Onwards</h3>
        <h3>Andheri Boys PG/Paying Guest</h3>
        <table class="contenttable">
          <tr>
            <th>Deposit Amount</th>
            <th>Maintenance</th>
            <th>Notice Period</th>
            <th>Electricity Charges</th>
          </tr>
          <tr>
            <td>Rs 5,000</td>
            <td>-</td>
            <td>1 month</td>
            <td>-</td>
          </tr>
          <tr>
            <th>Food Availability</th>
            <th>AC Rooms</th>
            <th>Parking</th>
            <th>Power Backup</th>
          </tr>
          <tr>
            <td>-</td>
            <td>Available</td>
            <td>Available</td>
            <td>Available</td>
            <tr>
              <th>Available for</th>
              <th>Preffered Tenants</th>
              <th>Total Number of Beds</th>
              <th>Operating Since</th>
            </tr>
            <tr>
              <td>Boys</td>
              <td>All</td>
              <td>23</td>
              <td>2013</td>
          </tr>
        </table>
        <button class="map-btn3" onclick="window.open('https://www.google.com/maps/place/Pious+Apartment/@19.1161536,72.8696044,21z/data=!4m6!3m5!1s0x3be7c90020814d87:0x84ccfb46c1b49681!8m2!3d19.1161663!4d72.8696103!16s%2Fg%2F11vyqw20v7?entry=ttu')">View on map</button>
        <a href="Andheri Boys PG.html" class="phone-btn3" style="margin-top: 40px;">Enter Your Details</a>
      </div>
  </div>
</div>

<div class="container">
  <div class="box">
      <div class="image4">
        <div class="image-slider">
          <img src="image4.jpg" alt="Example Image" width="350px" height="350px">
          <button class="prev-btn4"><</button>
          <button class="next-btn4">></button>
        </div>
      </div>
      <div class="content">
        <h3>Rs. 12,000 Onwards</h3>
        <h3>Zenden Space Juhu PG/Paying Guest</h3>
        <table class="contenttable">
          <tr>
            <th>Deposit Amount</th>
            <th>Maintenance</th>
            <th>Notice Period</th>
            <th>Electricity Charges</th>
          </tr>
          <tr>
            <td>Rs 24,000</td>
            <td>-</td>
            <td>1 month</td>
            <td>-</td>
          </tr>
          <tr>
            <th>Food Availability</th>
            <th>AC Rooms</th>
            <th>Parking</th>
            <th>Power Backup</th>
          </tr>
          <tr>
            <td>-</td>
            <td>Available</td>
            <td>-</td>
            <td>Available</td>
            <tr>
              <th>Available for</th>
              <th>Preffered Tenants</th>
              <th>Total Number of Beds</th>
              <th>Operating Since</th>
            </tr>
            <tr>
              <td>Boys</td>
              <td>All</td>
              <td>450</td>
              <td>2015</td>
          </tr>
        </table>
        <button class="map-btn4" onclick="window.open('https://www.google.com/maps/place/Zenden+Space/@19.0965842,72.8967594,18z/data=!3m1!4b1!4m6!3m5!1s0x3be7c9569dd2c2c5:0x2aed0065779ccf3a!8m2!3d19.0965819!4d72.8979064!16s%2Fg%2F11lckvvhqf?entry=ttu')">View on map</button>
        <a href="Zenden Space PG.html" class="phone-btn4" style="margin-top: 38px;">Enter Your Details</a>
      </div>
  </div>
</div>

<script>
function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "topnav") {
    x.className += " responsive";
  } else {
    x.className = "topnav";
  }
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const prevBtn = document.querySelector(".prev-btn");
  const nextBtn = document.querySelector(".next-btn");
  const images = ["image.jpg","image1.jpg","image5.jpg","image6.jpg","image7.jpg"]; // Add image URLs as needed
  let currentIndex = 0;

  function updateImage() {
    const imageElement = document.querySelector(".image img");
    imageElement.src = images[currentIndex];
  }

  prevBtn.addEventListener("click", function() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    updateImage();
  });

  nextBtn.addEventListener("click", function() {
    currentIndex = (currentIndex + 1) % images.length;
    updateImage();
  });

  updateImage();

  const prevBtn2 = document.querySelector(".prev-btn2");
  const nextBtn2 = document.querySelector(".next-btn2");
  const images2 = ["image2.jpg", "image8.jpg", "image9.jpg","image10.jpg","image11.jpg"]; // Add image URLs as needed
  let currentIndex2 = 0;

  function updateImage2() {
    const imageElement2 = document.querySelector(".image2 img");
    imageElement2.src = images2[currentIndex2];
  }

  prevBtn2.addEventListener("click", function() {
    currentIndex2 = (currentIndex2 - 1 + images2.length) % images2.length;
    updateImage2();
  });

  nextBtn2.addEventListener("click", function() {
    currentIndex2 = (currentIndex2 + 1) % images2.length;
    updateImage2();
  });

  updateImage2();

  const prevBtn3 = document.querySelector(".prev-btn3");
  const nextBtn3 = document.querySelector(".next-btn3");
  const images3 = ["image3.jpg","image12.jpg","image13.jpg","image14.jpg","image15.jpg","image16.jpg"]; // Add image URLs as needed
  let currentIndex3 = 0;

  function updateImage3() {
    const imageElement3 = document.querySelector(".image3 img");
    imageElement3.src = images3[currentIndex3];
  }

  prevBtn3.addEventListener("click", function() {
    currentIndex3 = (currentIndex3 - 1 + images3.length) % images3.length;
    updateImage3();
  });

  nextBtn3.addEventListener("click", function() {
    currentIndex3 = (currentIndex3 + 1) % images3.length;
    updateImage3();
  });

  updateImage3();

  const prevBtn4 = document.querySelector(".prev-btn4");
  const nextBtn4 = document.querySelector(".next-btn4");
  const images4 = ["image4.jpg", "image17.jpg", "image18.jpg","image19.jpg","image20.jpg","image21.jpg"]; // Add image URLs as needed
  let currentIndex4 = 0;

  function updateImage4() {
    const imageElement4 = document.querySelector(".image4 img");
    imageElement4.src = images4[currentIndex4];
  }

  prevBtn4.addEventListener("click", function() {
    currentIndex4 = (currentIndex4 - 1 + images4.length) % images4.length;
    updateImage4();
  });

  nextBtn4.addEventListener("click", function() {
    currentIndex4 = (currentIndex4 + 1) % images4.length;
    updateImage4();
  });

  updateImage4();
});
</script>

</body>
</html>