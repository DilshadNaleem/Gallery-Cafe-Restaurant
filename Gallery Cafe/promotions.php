
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="home.css">

    
    <style>
        
        *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
}

html{
    scroll-behavior: smooth;
}

section{
    width: 100%;
    height: 100vh;
}

section nav{
    display: flex;
    justify-content: space-around;
    align-items: center;
    position: fixed;
    right: 0;
    left: 0;
    background: white;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
    z-index: 1000;
}

section nav .logo img{
    width: 100px;
    cursor: pointer;
    margin: 7px 0;
}

section nav ul{
    list-style: none;
}

section nav ul li{
    display: inline-block;
    margin: 0 15px;
}

section nav ul li a{
    text-decoration: none;
    color: #000;
    font-weight: 500;
    font-size: 17px;
    transition: 0.1s;
}

section nav ul li a::after{
    content: '';
    width: 0;
    height: 2px;
    background: #fac031;
    display: block;
    transition: 0.2s linear;
}

section nav ul li a:hover::after{
    width: 100%;
}

section nav ul li a:hover{
    color: #fac031;
}

section nav .icon i{
    font-size: 18px;
    color: #000;
    margin: 0 5px;
    cursor: pointer;
    transition: 0.3s;
}

secrion nav.icon i:hover{
    color: #fac031;
}

nav{
display: none;
opacity: 0;
transition: opacity 0.5s ease, display 0s 0.5s;
}

#trigger-area:hover + nav,
nav:hover{
    display: flex;
    opacity: 1;
    transform-origin: opacity 0.5s ease, display 0s;
}


#trigger-area {
    height: 50px;
    background: transparent;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1;
}

section.content{
    padding-top: 60px;
}

.search{
    width: max-content;
    display: flex;
    padding: 14px;
    border-radius: 20px;
    background-color: #fac031;
    transition: box-shadow 0.25s;
}

.search:focus-within{
    background: #fac031;
}

.search-input{
    font-size: 16px;
    font-family: 'Lexend',sans-serif;
    color: #333333;
    margin-left: 14px;
    outline: none;
    border: none;
    background: transparent;
    width: 300px;
}

.search-input::placeholder,
.search-icon {
    color: rgba(0,0,0,0.5);
}

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .promotion {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px;
            justify-content: center;
        }
        .promo-item {
            width: 300px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .promo-item img {
            width: 100%;
            height: auto;
            border-bottom: 1px solid #ddd;
        }
        .promo-item .promo-text {
            padding: 15px;
        }
        .promo-item h3 {
            margin-top: 0;
            font-size: 1.5em;
            color: #333;
        }
        .promo-item p {
            color: #666;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<section id="Home">
<div id="trigger-area"></div>
        <nav>
            <div class="logo">
                <img src="image/logo.png">
            </div>

            <ul>
                <li><a href="#Home">Home</a></li>
                <li><a href="#About">About</a></li>
                <li><a href="#Menu">Menu</a></li>
                <li><a href="#Gallary">Gallary</a></li>
                <li><a href="#Review">Review</a></li>
                <li><a href="#Order">Order</a></li>
                <li> <a href="signin.html">Register</a></li>
            </ul>

            <div class="icon">
                <i class="fa-solid fa-heart"></i>
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            
            <div class="search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <span class="search-icon material-symbols-outlined"></span>
                <input type="search" class="search-input" placeholder="Search"> 
            </div>
        </nav>

    <div class="promotion">
        <div class="promo-item">
            <img src="image/promotion1.jpg" alt="Promotion Image">
            <div class="promo-text">
                <h3>Special Offer</h3>
                <p>Enjoy our special promotion on selected dishes. Limited time only!</p>
            </div>
        </div>
        <div class="promo-item">
            <img src="image/promotoion.jpg" alt="Promotion Image">
            <div class="promo-text">
                <h3>Free Vouchers</h3>
                <p>Join us for happy hour drinks with live music every Friday evening.</p>
            </div>
        </div>
        <div class="promo-item">
            <img src="image/hnb.jpg" alt="Promotion Image">
            <div class="promo-text">
                <h3>Happy Off</h3>
                <p>Join us for get all HNB Credit cards 20% only on Fridays.</p>
            </div>
        </div>
        <div class="promo-item">
            <img src="image/coupon.jpg" alt="Promotion Image">
            <div class="promo-text">
                <h3>Happy Meal</h3>
                <p>Join us for get 50% off of vouchers.</p>
            </div>
        </div>
    </div>

</div>

    
</body>
</html>