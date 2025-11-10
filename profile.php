<?php
session_start();

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$redirect_from_payment = isset($_GET['redirect']) && $_GET['redirect'] === 'payment';

$address = isset($_SESSION['user_address']) ? $_SESSION['user_address'] : '';
$contact_number = isset($_SESSION['user_contact']) ? $_SESSION['user_contact'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $address = $_POST['address'] ?? '';
        $contact_number = $_POST['contact_number'] ?? '';
        
        $_SESSION['user_address'] = $address;
        $_SESSION['user_contact'] = $contact_number;
        
        $success_message = "Profile updated successfully!";
        
        if ($redirect_from_payment) {
            header("Location: payment_method.php");
            exit();
        }
    } elseif (isset($_POST['logout'])) {
        header("Location: logout.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Healthy Bites</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }

        .profile-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        .profile-container .back-arrow {
            position: absolute;
            top: 20px;
            left: 20px;
            cursor: pointer;
        }

        .profile-container .back-arrow img {
            width: 40px; 
            height: 40px; 
        }

        .profile-container .profile-pic {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-top: 20px;
        }

        .profile-container h1 {
            font-size: 24px;
            margin-top: 20px;
        }

        .profile-container p {
            font-size: 18px;
            color: #666;
            margin-top: 10px;
        }

        .profile-container form button {
            background-color: #ff5c5c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            transition: background-color 0.3s;
        }

        .profile-container form button:hover {
            background-color: #ff2a2a;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .form-group textarea {
            height: 80px;
            resize: vertical;
        }

        .success-message {
            color: #27ae60;
            background-color: #d4edda;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }

        .location-btn {
            background-color: #3498db;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 5px;
            transition: background-color 0.3s;
            width: 100%;
        }

        .location-btn:hover {
            background-color: #2980b9;
        }

        .location-btn:disabled {
            background-color: #bdc3c7;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
<main>
    <div class="profile-container">
        <a href="index.php" class="back-arrow">
            <img src="food_images/arrow_icon.png" alt="Back Arrow">
        </a>

        <img src="logo.jpg" alt="Profile Picture" class="profile-pic">

        <h1>Welcome, <?php echo $username; ?>!</h1>
        
        <?php if ($redirect_from_payment): ?>
            <div class="success-message" style="display: block; background-color: #fff3cd; color: #856404;">
                Please set your delivery address and contact number to proceed with checkout.
            </div>
        <?php endif; ?>
        
        <div id="successMessage" class="success-message" style="display: <?php echo isset($success_message) ? 'block' : 'none'; ?>;">
            <?php echo isset($success_message) ? $success_message : ''; ?>
        </div>

        <form method="post">
            <div class="form-group">
                <label for="address">Delivery Address:</label>
                <textarea id="address" name="address" placeholder="Address will be populated automatically" readonly><?php echo htmlspecialchars($address); ?></textarea>
                <button type="button" class="location-btn" id="getLocationBtn">Get Current Location</button>
            </div>
            
            <div class="form-group">
                <label for="contact_number">Contact Number:</label>
                <input type="text" id="contact_number" name="contact_number" placeholder="Enter your phone number" value="<?php echo htmlspecialchars($contact_number); ?>">
            </div>
            
            <button type="submit" name="update_profile">Update Profile</button>
        </form>
        
        <form action="logout.php" method="post" style="margin-top: 10px;">
            <button type="submit" name="logout">Logout</button>
        </form>
    </div>
</main>

    <script>
        // Show success message if it exists and hide it after 3 seconds
        window.onload = function() {
            const successMessage = document.getElementById('successMessage');
            if (successMessage && successMessage.style.display === 'block') {
                setTimeout(function() {
                    successMessage.style.display = 'none';
                }, 3000);
            }
        };
        
        // Geolocation functionality
        document.getElementById('getLocationBtn').addEventListener('click', function() {
            const btn = this;
            const addressField = document.getElementById('address');
            
            // Disable button while processing
            btn.disabled = true;
            btn.textContent = 'Getting location...';
            
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    // Success callback
                    function(position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        
                        // Use reverse geocoding to get address with more details
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&addressdetails=1`)
                            .then(response => response.json())
                            .then(data => {
                                if (data && data.address) {
                                    // Build a more structured address with postal code
                                    const addressParts = [];
                                    
                                    // Add house number and road if available
                                    if (data.address.house_number) {
                                        addressParts.push(data.address.house_number);
                                    }
                                    if (data.address.road) {
                                        addressParts.push(data.address.road);
                                    }
                                    
                                    // Add neighborhood or suburb if available
                                    if (data.address.neighbourhood) {
                                        addressParts.push(data.address.neighbourhood);
                                    } else if (data.address.suburb) {
                                        addressParts.push(data.address.suburb);
                                    }
                                    
                                    // Add city/town
                                    if (data.address.city) {
                                        addressParts.push(data.address.city);
                                    } else if (data.address.town) {
                                        addressParts.push(data.address.town);
                                    } else if (data.address.village) {
                                        addressParts.push(data.address.village);
                                    }
                                    
                                    // Add state/region
                                    if (data.address.state) {
                                        addressParts.push(data.address.state);
                                    }
                                    
                                    // Add postal code (place it after city for better formatting)
                                    if (data.address.postcode) {
                                        // Find the city index and insert postcode after it
                                        let cityIndex = -1;
                                        if (data.address.city) {
                                            cityIndex = addressParts.indexOf(data.address.city);
                                        } else if (data.address.town) {
                                            cityIndex = addressParts.indexOf(data.address.town);
                                        } else if (data.address.village) {
                                            cityIndex = addressParts.indexOf(data.address.village);
                                        }
                                        
                                        if (cityIndex !== -1) {
                                            addressParts.splice(cityIndex + 1, 0, data.address.postcode);
                                        } else {
                                            addressParts.push(data.address.postcode);
                                        }
                                    }
                                    
                                    // Add country
                                    if (data.address.country) {
                                        addressParts.push(data.address.country);
                                    }
                                    
                                    // Join all parts with commas
                                    let formattedAddress = addressParts.join(', ');
                                    
                                    // If our formatting didn't produce a good result, try to format it better
                                    if (formattedAddress && formattedAddress.length < 10) {
                                        // If the formatted address is too short, use display_name
                                        formattedAddress = data.display_name;
                                    }
                                    
                                    if (formattedAddress && formattedAddress.length > 5) {
                                        addressField.value = formattedAddress;
                                    } else {
                                        // Fallback to display_name if our formatting didn't work
                                        addressField.value = data.display_name || `Latitude: ${lat}, Longitude: ${lon}`;
                                    }
                                } else if (data && data.display_name) {
                                    // Fallback to display_name
                                    addressField.value = data.display_name;
                                } else {
                                    // Fallback to coordinates
                                    addressField.value = `Latitude: ${lat}, Longitude: ${lon}`;
                                }
                                
                                // Re-enable button
                                btn.disabled = false;
                                btn.textContent = 'Get Current Location';
                            })
                            .catch(error => {
                                console.error('Error fetching address:', error);
                                addressField.value = `Latitude: ${lat}, Longitude: ${lon}`;
                                
                                // Re-enable button
                                btn.disabled = false;
                                btn.textContent = 'Get Current Location';
                            });
                    },
                    // Error callback
                    function(error) {
                        console.error('Geolocation error:', error);
                        
                        let errorMessage = 'Unable to retrieve your location. ';
                        
                        switch(error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage += 'Location access denied. Please enable location permissions in your browser.';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage += 'Location information is unavailable.';
                                break;
                            case error.TIMEOUT:
                                errorMessage += 'The request to get user location timed out.';
                                break;
                            case error.UNKNOWN_ERROR:
                                errorMessage += 'An unknown error occurred.';
                                break;
                        }
                        
                        alert(errorMessage);
                        
                        // Re-enable button
                        btn.disabled = false;
                        btn.textContent = 'Get Current Location';
                    }
                );
            } else {
                alert('Geolocation is not supported by this browser.');
                
                // Re-enable button
                btn.disabled = false;
                btn.textContent = 'Get Current Location';
            }
        });
    </script>
</body>
</html>
