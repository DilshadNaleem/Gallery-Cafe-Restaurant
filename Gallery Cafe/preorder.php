<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pre Order</title>
    <link rel="stylesheet" href="order.css">
</head>
<body>
   
<section id="Home">
<div id="trigger-area"></div>
        <nav>
            <div class="logo">
                <img src="image/logo.png">
            </div>

            <ul>
                <li><a href="registeredhome.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="parking.html">Parking</a></li>
                <li><a href="reservation.html">Table Reservation</a></li>
                <li><a href="itemsearch.php">Search Item</a></li>
            </ul>

            <div class="icon">
                <i class="fa-solid fa-heart"></i>
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            
            
        </nav>


        <div class="order" id="Order">
            <h1><span>Pre Order</span> Now</h1>
            <div class="order_main">
                <div class="order_image">
                    <img src="image/order_image.png" alt="Order Image">
                </div>


                <form id="orderForm" method="post" action="orderconfirm.php">
    <div class="input">
        <p>Customer Name</p>
        <input type="text" placeholder="Customer name" required id="customername" name="customername">
        <span id="customername-error" class="error-message"></span>
    </div>
    <div class="input">
        <p>Email</p>
        <input type="email" placeholder="your email" name="email" required id="email">
        <span id="email-error" class="error-message"></span>
    </div>
    <div class="input">
        <p>Contact Number</p>
        <input placeholder="your number" id="contactnumber" name="contact" required>
        <span id="contactsnumber-error" class="error-message"></span>
    </div>
    <div class="input">
        <p>Quantity</p>
        <input type="number" placeholder="Order number" name="quantity" required id="quantity" min="1" max="15" step="1" value="1">
        <span id="quantity-error" class="error-message"></span>
    </div>
    
    <div class="input">
        <p>Food Type</p>
        <select id="foodtype" name="foodtype" onchange="populateFoodNames(this.value)" required>
            <option value="">Select Food Type</option>
            <?php
          include 'connection.php';
           
            $sql = "SELECT DISTINCT foodtype FROM food_item";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['foodtype'] . "'>" . $row['foodtype'] . "</option>";
                }
            } else {
                echo "<option value=''>No food types found</option>";
            }
            
           
            $conn->close();
            ?>
        </select>
        <span id="foodtype-error" class="error-message"></span>
    </div>
    
    <div class="input">
        <p>Food Name</p>
        <select name="foodname" id="foodname" required>
            <option value="">Select Food Name</option>
            <?php
            include 'connection.php';
            
            $sql = "SELECT DISTINCT foodname FROM food_item";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['foodname'] . "'>" . $row['foodname'] . "</option>";
                }
            } else {
                echo "<option value=''>No food types found</option>";
            }
            ?>
        </select>
        <span id="foodname-error" class="error-message"></span>
    </div>
    
    <div class="input">
        <p>Date</p>
        <input type="date" id="date" name="date" required>
        <span id="date-error" class="error-message"></span>
    </div>
    <div class="input">
        <p>Time</p>
        <input type="time" name="time" id="time" required>
        <span id="time-error" class="error-message"></span>
    </div><br><br>
    <button type="submit" onclick="addToCart()" class="order_btn">Add to Cart</button>
    <a href="registeredhome.php">Back</a>
</form>

                <h2></h2>
                <ul id="cart"></ul>
                <button type="submit" onclick="submitOrder()" class="order_btn" action>Submit Order</button>
            </div>
        </div>
    </section>

    <script>


      
    let cart = [];

    function validateOrderForm() {
        let isValid = true;
        document.querySelectorAll('.error-message').forEach(span => span.textContent = '');
        const customerName = document.getElementById('customername').value;
        if (customerName.trim() === '') {
            document.getElementById('customername-error').textContent = 'Customer name is required.';
            isValid = false;
        }
        const email = document.getElementById('email').value;
        const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if (!emailPattern.test(email)) {
            document.getElementById('email-error').textContent = 'Please enter a valid email address.';
            isValid = false;
        }
        const contactNumber = document.getElementById('contactnumber').value;
        const contactNumberPattern = /^[0-9]{10}$/;
        if (!contactNumberPattern.test(contactNumber)) {
            document.getElementById('contactsnumber-error').textContent = 'Please enter a valid 10-digit contact number.';
            isValid = false;
        }
        const quantity = document.getElementById('quantity').value;
        if (quantity < 1 || quantity > 15) {
            document.getElementById('quantity-error').textContent = 'Quantity must be between 1 and 15.';
            isValid = false;
        }
        const foodName = document.getElementById('foodname').value;
        if (foodName.trim() === '') {
            document.getElementById('foodname-error').textContent = 'Food name is required.';
            isValid = false;
        }
        const date = document.getElementById('date').value;
        if (date.trim() === '') {
            document.getElementById('date-error').textContent = 'Date is required.';
            isValid = false;
        }
        const time = document.getElementById('time').value;
        if (time.trim() === '') {
            document.getElementById('time-error').textContent = 'Time is required.';
            isValid = false;
        }
        return isValid;
    }

    function addToCart() {
        if (validateOrderForm()) {
            const customerName = document.getElementById('customername').value;
            const email = document.getElementById('email').value;
            const contactNumber = document.getElementById('contactnumber').value;
            const quantity = document.getElementById('quantity').value;
            const foodType = document.getElementById('foodtype').value;
            const foodName = document.getElementById('foodname').value;
            const date = document.getElementById('date').value;
            const time = document.getElementById('time').value;

            const orderItem = {
                customerName,
                email,
                contactNumber,
                quantity,
                foodType,
                foodName,
                date,
                time
            };

            cart.push(orderItem);
            displayCart();
            document.getElementById('orderForm').reset();
        }
    }

  function displayCart() {
    const cartList = document.getElementById('cart');
    cartList.innerHTML = ''; // Clear existing content

    if (cart.length === 0) {
        cartList.innerHTML = '<p>Your cart is empty!</p>';
        return;
    }

    // Create table and table header
    const table = document.createElement('table');
    table.innerHTML = `
        <thead>
            <tr>
                <th>Customer Name</th>
                <th>Food Name</th>
                <th>Food Type</th>
                <th>Quantity</th>
                <th>Date</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            ${cart.map((item, index) => `
                <tr>
                    <td>${item.customerName}</td>
                    <td>${item.foodName}</td>
                    <td>${item.foodType}</td>
                    <td>${item.quantity}</td>
                    <td>${item.date}</td>
                    <td>${item.time}</td>
                    <td><button onclick="removeFromCart(${index})">Remove</button></td>
                </tr>
            `).join('')}
        </tbody>
    `;

    cartList.appendChild(table);
}


    function removeFromCart(index) {
        cart.splice(index, 1);
        displayCart();
    }

    function submitOrder() {
    if (cart.length > 0) {
        // Create a form data object
        const formData = new FormData();
        formData.append('cartData', JSON.stringify(cart));
        
        fetch('orderconfirm.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            console.log('Response from server:', data);
            alert('Order submitted successfully!');
            cart = [];
            displayCart();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to submit order. Please try again.');
        });
    } else {
        alert('Your cart is empty!');
    }
}





</script>

  
</body>
</html>
