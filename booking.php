<!-- <?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['start']) && isset($_POST['end'])) {
        $start = $_POST['start'];
        $end = $_POST['end'];

        $_SESSION['startLocation'] = $start;
        $_SESSION['endLocation'] = $end;

        echo "Session data stored successfully.";
    } else {
        echo "Error: Please provide both start and end locations.";
    }
} else {
    echo "Error: Invalid request method.";
}
?> -->


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ASMcabs</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
  <link rel="stylesheet" href="styles/nav2.css">

  <style>
    *{
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    body{
      overflow: hidden;
    }
    #map{
      height: 100vh;
      width: 100%;
      position: relative;
    }

    .formblock{
      position: absolute;
      width: 20vw;
      top: 9vh;
      left: 10px;
      background-color: white;
      padding: 10px;
      border-radius: 5px;
      z-index: 1000;
    }

  .formblock input[type="text"]{
    display: block;
    width: 100%;
    box-sizing: border-box;
    border-radius: 8px;
    border: 1px solid #c4c4c4;
    padding: 1em;
    margin-bottom: 1.25rem;
    font-size: 0.875rem;
  }

  #proceedBtn {
    color: black;
    border: 2px solid black;
    border-radius: 10px;
    padding: 5px 10px;
    font-size:1rem;
    cursor: pointer;
  }

  #startRideBtn, #paymentbtn{
    width: 50%;
    color: black;
    border: 2px solid black;
    border-radius: 10px;
    padding: 5px 10px;
    font-size:1rem;
    cursor: pointer;

  }

#rideOptions {
    font-size: larger;
    font-weight: 900;
}

.ride-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 10px;
    padding: 5px 10px; 
    cursor: pointer; 
    border-radius: 5px;
    transition: background-color 0.3s; 
}

.ride-option:hover {
    background-color: lightgray; 
}

.ride-option img {
    margin-right: 10px; 
    width: 50px;
    height: 50px;
}

.ride-option span {
    margin-left: 5%; 
}

.custom-popup {
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    z-index: 9999;
    width: 30vw;
    /* height: 25vh; */
}

.custom-popup h3 {
    margin-bottom: 10px;
}

.custom-popup p {
    margin-bottom: 5px;
}

.custom-popup strong {
    font-weight: bold;
}

#contactDriverBtn, #cancelBtn, #searchAgainBtn{
  background-color: rgb(39, 191, 230);
  
  color: black;
  border: 2px solid black;
  border-radius: 10px;
  padding: 5px 10px;
  font-size: 1rem;
  cursor: pointer;
}

#cancelBtn{
  border-radius: 50%;
}

#details{
  display: flex;
    align-items: center;
    justify-content: space-between;
}

span{
  font-size: larger;
  font-weight: bolder;
}

/* Loading screen styles */
.loading-screen {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.7);
    z-index: 9999;
}

.loader {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border: 8px solid #f3f3f3;
    border-top: 8px solid #3498db;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 2s linear infinite;
}

/* Animation for the spinner */
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}


</style>

</head>
<body>
  <nav>
    <ul>
      <li><a href="p-profile.php">ASMcabs</a></li>
      <li onclick="showprofile()"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="M234-276q51-39 114-61.5T480-360q69 0 132 22.5T726-276q35-41 54.5-93T800-480q0-133-93.5-226.5T480-800q-133 0-226.5 93.5T160-480q0 59 19.5 111t54.5 93Zm246-164q-59 0-99.5-40.5T340-580q0-59 40.5-99.5T480-720q59 0 99.5 40.5T620-580q0 59-40.5 99.5T480-440Zm0 360q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q53 0 100-15.5t86-44.5q-39-29-86-44.5T480-280q-53 0-100 15.5T294-220q39 29 86 44.5T480-160Zm0-360q26 0 43-17t17-43q0-26-17-43t-43-17q-26 0-43 17t-17 43q0 26 17 43t43 17Zm0-60Zm0 360Z" fill="white"/></svg></a></li>
    </ul>
    <ul class="sidebar">
      <li onclick="hideprofile()"><a href="#"><svg xmlns="http://www.w3.org/2000/svg" height="24" viewBox="0 -960 960 960" width="24"><path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z"/ fill="white"></svg></a></li>
      <li><a href="#">Ride history</a></li>
      <li><a href="#">Book Now</a></li>
      <li><a href="#">Wallet</a></li>
      <li><a href="#">Settings</a></li>
      <li><a href="#">Log out</a></li>
    </ul>
  </nav>

  <div id="map"></div>
 <div class="formblock" id="formBlock">
    <form id="form" method="post">
        <input type="text" name="start" id="start" placeholder="Source"><br>
        <input type="text" name="end" id="end" placeholder="Destination"><br><br>
        <button type="submit" id="proceedBtn">Proceed</button>
      
      <div id="rideOptions" style="display: none;">
        <h2>Rides</h2><br>
        <div class="ride-option" id="autorickshaw">
            <img src="images/autorickshaw_icon2.png" alt="Autorickshaw" width="50" height="50">
            <span>Rs. <span id="autorickshawPrice"></span></span>
        </div>
        <div class="ride-option" id="taxi">
            <img src="images/taxi_icon3.png" alt="Taxi" width="50" height="50">
            <span>Rs. <span id="taxiPrice"></span></span>
        </div>
        <!-- <div class="ride-option" id="seden">
            <img src="images/seden_icon.png" alt="Seden" width="50" height="50">
            <span>Rs. <span id="sedenPrice"></span></span>
        </div> -->
        <div class="ride-option" id="hatchback">
            <img src="images/hatchback_icon2.png" alt="Hatchback" width="50" height="50">
            <span>Rs. <span id="hatchbackPrice"></span></span>
        </div>
        <div class="ride-option" id="suv">
            <img src="images/suv_icon2.png" alt="SUV" width="50" height="50">
            <span>Rs. <span id="suvPrice"></span></span>
        </div>
      </div>
      
    </form>
    <button type="button" id="startRideBtn" style="display: none;">Start Ride</button><br>
    <button type="button" id="paymentbtn"  style="display: none;">Payment</button>
    

</div>



      </form>
  </div>
  <!-- Loading screen -->
<div id="loadingScreen" class="loading-screen">
    <div class="loader"></div>
</div>

<div id="rideDetails"></div>
<button type="button" id="startRideBtn">Start Ride</button>


  <div id="popupMessage"></div>


  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
  <script src="https://unpkg.com/leaflet-search"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-routing-machine/3.2.12/leaflet-routing-machine.min.js"></script>

  

<script>
  const map = L.map('map', {
    dragging: true,
    zoomControl: true,
  }).setView([19.0760, 72.8777], 11.6);
  map.scrollWheelZoom.disable();
  const tileurl = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';

  const attribution = '&copy; <a href="https://openstreetmap.org/copyright">OpenStreetMap</a> contributors, Coded by coder\'s gyan with  ♥';

  const tiles = L.tileLayer(tileurl, { attribution });
  tiles.addTo(map);

  const routingControl = L.Routing.control({
    waypoints: [
      L.latLng(0, 0), 
      L.latLng(0, 0) 
    ],
    router: new L.Routing.osrmv1({
      serviceUrl: 'https://router.project-osrm.org/route/v1'
    }),
    routeWhileDragging: true,
    show: false, 
    createMarker: function(i, waypoint, n) {
      
      return L.marker(waypoint.latLng, {
        draggable: true, 
        icon: L.icon({ iconUrl: i === 0 ? 'loc3.png' : 'loc3.png', iconSize: [32, 32] }) 
      });
    },
    lineOptions: {
      styles: [{ color: '#3388ff', opacity: 0.7, weight: 5 }]
    }
  }).addTo(map);

  document.getElementById('form').addEventListener('submit', function (event) {
    event.preventDefault(); 

    const start = document.getElementById('start').value;
    const end = document.getElementById('end').value;

fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${start}`)
    .then(response => response.json())
    .then(startData => {
        const startLat = parseFloat(startData[0].lat);
        const startLon = parseFloat(startData[0].lon);

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${end}`)
            .then(response => response.json())
            .then(endData => {
                const endLat = parseFloat(endData[0].lat);
                const endLon = parseFloat(endData[0].lon);

                routingControl.setWaypoints([]);

                routingControl.setWaypoints([
                    L.latLng(startLat, startLon),
                    L.latLng(endLat, endLon)
                ]);

                const bounds = L.latLngBounds([
                    [startLat, startLon],
                    [endLat, endLon]
                ]);
                map.fitBounds(bounds);

                document.getElementById('proceedBtn').style.display = 'none';
                document.getElementById('rideOptions').style.display = 'block';

                const distance = calculateDistance(startLat, startLon, endLat, endLon);

                let autorickshawPrice, taxiPrice, hatchbackPrice, suvPrice;

                if (distance > 1.5) {
                    autorickshawPrice = Math.floor(calculatePrice(distance, 20));
                    taxiPrice = Math.floor(calculatePrice(distance, 25));
                    // sedenPrice = Math.floor(calculatePrice(distance, 28));
                    hatchbackPrice = Math.floor(calculatePrice(distance, 30));
                    suvPrice = Math.floor(calculatePrice(distance, 35));
                } else {
                    autorickshawPrice = 20;
                    taxiPrice = 25;
                    // sedenPrice = 28;
                    hatchbackPrice = 30;
                    suvPrice = 35;
                }

                document.getElementById('rideOptions').style.display = 'block';
                document.getElementById('autorickshaw').innerHTML = `<img src="images/autorickshaw_icon2.png" alt="Autorickshaw" width="50" height="40">Rs. ${autorickshawPrice}`;
                document.getElementById('taxi').innerHTML = `<img src="images/seden_icon2.png" alt="Taxi" width="60" height="60">Rs. ${taxiPrice}`;
                // document.getElementById('seden').innerHTML = `<img src="images/seden_icon2.png" alt="Seden" width="60" height="60">Rs. ${sedenPrice}`;
                document.getElementById('hatchback').innerHTML = `<img src="images/hatchback_icon2.png" alt="Hatchback" width="60" height="60"> Rs. ${hatchbackPrice}`;
                document.getElementById('suv').innerHTML = `<img src="images/suv_icon2.png" alt="SUV" width="60" height="60"> Rs. ${suvPrice}`;
            })
            .catch(error => console.error('Error:', error));
    })
    .catch(error => console.error('Error:', error));

  });

    function calculateDistance(lat1, lon1, lat2, lon2) {
      const R = 6371; 
      const dLat = deg2rad(lat2 - lat1);
      const dLon = deg2rad(lon2 - lon1);
      const a =
          Math.sin(dLat / 2) * Math.sin(dLat / 2) +
          Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
          Math.sin(dLon / 2) * Math.sin(dLon / 2);
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
      const d = R * c; 
      return d;
  }

  function deg2rad(deg) {
      return deg * (Math.PI / 180)
  }

  function calculatePrice(distance, ratePerKm) {
      return distance * ratePerKm;
  }

  document.getElementsByClassName('leaflet-routing-container')[0].style.display = 'none';
</script>


<script>
document.addEventListener('DOMContentLoaded', function() {
  console.log('DOMContentLoaded event fired');
    // Add click event listeners to ride options
    const rideOptions = document.querySelectorAll('.ride-option');
    rideOptions.forEach(option => {
        option.addEventListener('click', function() {
            const start = document.getElementById('start').value;
            const end = document.getElementById('end').value;
            const rideOption = option.id; // Assuming ride option ID matches backend identifier

            // Check if start and end locations are provided
            if (start && end) {
                // Function to fetch driver details from the server
                function fetchDriverDetails() {
                    // Create a new XMLHttpRequest object
                    const xhr = new XMLHttpRequest();

                    // Configure the request
                    xhr.open('POST', 'get_drivers.php', true);
                    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

                    // Define what happens on successful data submission
                    xhr.onload = function() {
                        if (xhr.status === 200) {
                            // Process the response from the server
                            const response = xhr.responseText;
                            if (response.trim() === 'No drivers available') {
                                alert('No drivers available for the selected ride option.');
                            } else {
                                // Parse the response and display driver's location on the map
                                const driverDetails = response.split(',');
                                const driverName = driverDetails[0];
                                const driverPhone = driverDetails[1];
                                const driverLicense = driverDetails[2];

                                // Create a custom styled popup
                                const popup = document.createElement('div');
                                popup.classList.add('custom-popup');
                                popup.innerHTML = `
                                    <div id="details">
                                    <span>Driver Details</span><button id="cancelBtn">X</button>
                                    </div><br>
                                    <p><strong>Name:</strong> ${driverName}</p>
                                    <p><strong>Phone:</strong> ${driverPhone}</p>
                                    <p><strong>License:</strong> ${driverLicense}</p><br>
                                    <button id="contactDriverBtn">Contact Driver</button>
                                    <button id="searchAgainBtn">Search Again</button>
                                `;

                                // Add event listener to the "Contact Driver" button
                                const contactDriverBtn = popup.querySelector('#contactDriverBtn');
                                contactDriverBtn.addEventListener('click', function() {
                                    // Get the price from the calculated price
                                    const priceElement = document.querySelector(`#${rideOption}`);
                                    const price = priceElement.innerText.replace('Rs. ', '');

                                    // Store passenger details in local storage
                                    const passengerDetails = {
                                        startLocation: start,
                                        endLocation: end,
                                        price: price
                                    };
                                    localStorage.setItem('passengerDetails', JSON.stringify(passengerDetails));

                                    const startRideBtn = document.getElementById('startRideBtn');
                                    const paymentbtn = document.getElementById('paymentbtn');

                                    startRideBtn.style.display = 'block'; 
                                    paymentbtn.style.display = 'block';
                                    console.log(startRideBtn); 
                                    
                                    

                                    
                                    // Inform the user that the request has been sent
                                    alert('Passenger details sent to driver dashboard.');

                                    // Optionally, update the UI to reflect that the request has been sent
                                });

                                // Add event listener to the "Search Again" button
                                const searchAgainBtn = popup.querySelector('#searchAgainBtn');
                                searchAgainBtn.addEventListener('click', function() {
                                    popup.remove(); // Remove the existing popup
                                    fetchDriverDetails(); // Fetch new driver details
                                });

                                // Add event listener to the "Cancel" button
                                const cancelBtn = popup.querySelector('#cancelBtn');
                                cancelBtn.addEventListener('click', function() {
                                    popup.remove(); // Remove the popup
                                });

                                document.body.appendChild(popup);
                            }
                        } else {
                            // Handle errors
                            console.error('Request failed. Status:', xhr.status);
                            alert('Failed to fetch driver data. Please try again later.');
                        }
                    };

                    // Handle network errors
                    xhr.onerror = function() {
                        console.error('Request failed. Network error');
                        alert('An error occurred while fetching driver data. Please try again later.');
                    };

                    // Send the request with start, end, and ride option data
                    xhr.send(`start=${start}&end=${end}&rideOption=${rideOption}`);
                }

                // Call the function to fetch driver details
                fetchDriverDetails();
            } else {
                alert('Please provide both start and end locations.');
            }
        });
    });
});


</script>
<script>
document.getElementById('startRideBtn').addEventListener('click', function() {
    // Clear any existing waypoints from the routing control
    routingControl.setWaypoints([]);

    // Calculate the coordinates of start and end locations using Nominatim API
    const startLocation = document.getElementById('start').value;
    const endLocation = document.getElementById('end').value;

    fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${startLocation}`)
        .then(response => response.json())
        .then(startData => {
            const startLat = parseFloat(startData[0].lat);
            const startLon = parseFloat(startData[0].lon);

            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${endLocation}`)
                .then(response => response.json())
                .then(endData => {
                    const endLat = parseFloat(endData[0].lat);
                    const endLon = parseFloat(endData[0].lon);

                    // Set the waypoints for the routing control
                    routingControl.setWaypoints([
                        L.latLng(startLat, startLon),
                        L.latLng(endLat, endLon)
                    ]);

                    // Fit the map bounds to show the entire route
                    const bounds = L.latLngBounds([
                        [startLat, startLon],
                        [endLat, endLon]
                    ]);
                    map.fitBounds(bounds);

                    // Animate the marker along the route
                    routingControl.on('routesfound', function (e) {
                        const routeCoordinates = e.routes[0].coordinates;

                        // Create a marker for animation
                        const animatedMarker = L.marker(routeCoordinates[0], {
                            icon: L.icon({ iconUrl: 'images/taxi_icon.png', iconSize: [32, 32] }),
                            zIndexOffset: 1000 // Make sure the marker appears above the route
                        }).addTo(map);

                        e.routes[0].coordinates.forEach(function (coord, index) {
                            setTimeout(function () {
                                animatedMarker.setLatLng([coord.lat, coord.lng]);
                            }, 500 * index);
                        });

                        // Listen for the 'routecomplete' event on the routing control
                        routingControl.on('routecomplete', function(e) {
                            // Check if the routing is complete and the end location is reached
                            const route = e.route;
                            const endLocation = route.coordinates[route.coordinates.length - 1];
                            const currentLocation = animatedMarker.getLatLng();

                            if (currentLocation.equals(L.latLng(endLocation.lat, endLocation.lng))) {
                                // If the animated marker reaches the end location, display the payment popup
                                displayPaymentPopup();
                            }
                        });
                    });

                })
                .catch(error => console.error('Error:', error));
        })
        .catch(error => console.error('Error:', error));
});

// Function to display the payment popup
function displayPaymentPopup() {
    // Your code to display the payment popup goes here
    // For example:
    alert('Reached destination. Please select payment option.');
}


</script>




</body>
</html>
