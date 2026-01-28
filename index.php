<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mayank Footwear Point - Jhansi</title>
    <style>
        * { 
            margin: 0; 
            padding: 0;
             box-sizing: border-box; 
             font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
             }
        body { 
            background-color: #f4f4f4; 
            color: #333; 
        max-width:100% ;
    }
            
       
        header { 
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #dadfe4; 
            color: rgb(0, 0, 0); 
            padding: 1rem;
             text-align: center; 
             position: sticky;
              top: 0; 
              z-index: 1000; 
            }
        header h1 { 
            font-size: 3rem; 
        }
        header p{
            font-size: 1.3rem;
        }
        header .order{
              font-size: 1em;
          background-color: #ffffff;
          width: 10em;
          height: 2.4em;
          border-radius: 25px;
          cursor: pointer;
        }

      
        .hero {
             background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('image/15.png'); 
                height: 400px;
                 background-size: cover; 
                 background-position: center;
                  display: flex; 
                  flex-direction: column; 
                justify-content: center;
                 align-items: center; color:
                  white; text-align: center;
                 }
        .hero h2 { 
            font-size: 3rem; 
            margin-bottom: 10px;
         }
        .hero p { 
            font-size: 1.2rem; 
        }

     
        .container {
             max-width: 1100px;
              margin: 2rem auto;
               padding: 0 20px;
             }
        .section-title { 
            text-align: center;
             margin-bottom: 2rem; 
             color: #2c3e50; 
             border-bottom: 3px solid #2c3e50;
              display: inline-block;
               padding-bottom: 5px;
             }
        .product-grid1{ 
            display: grid; 
            grid-template-columns: repeat(3, 1fr);
             gap: 20px;
             }
        
        .card {
             background: white; 
             border-radius: 8px;
              overflow: hidden; 
              box-shadow: 0 4px 8px rgba(0,0,0,0.1);
               transition: 0.3s; 
               text-align: center; 
            }
        .card:hover { 
            transform: translateY(-5px); 
        }
        .card img {
             width: 100%; 
             height: 200px; 
             object-fit: cover;
             }
        .card h3 {
             margin: 15px 0; 
            }
        .card p { 
            color: #27ae60; 
            font-weight: bold; 
            font-size: 1.2rem; 
            margin-bottom: 15px;
         }
        .btn {
             background: #e67e22;
              color: white;
               padding: 10px 20px; 
               border: none;
                border-radius: 5px; 
                cursor: pointer;
                 margin-bottom: 15px; 
                 text-decoration: none; 
                 display: inline-block; 
                }


.filters { 
    text-align: center;
     margin: 50px 0;
     }
        .filter-btn {
            background-color: #b095fa;
            font-size: 1em;
          width: 10em;
          height: 2.4em;
          border-radius: 25px;
          cursor: pointer;
        }
       


        
        .product-grid {
            display: grid;
             grid-template-columns: repeat(3,1fr);
             padding: 2em;
            gap: 3em;
             margin-bottom: 5em;
        }
        .glass-card {
            border-radius: 20px; 
            padding: 2em;
            border: 1px solid rgba(255,255,255,0.1);
             backdrop-filter: blur(5px);
            transition: 0.5s; 
            position: relative;
        }
        .glass-card:hover { background: rgba(255,255,255,0.2); 
            transform: translateY(-10px);
         }
        .glass-card img { 
            width: 100%; 
            border-radius: 15px; 
            margin-bottom: 15px; 
        }
        
        
             .glc{
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 20%;
             }
             .glc span{
                font-size:2em;
                font-weight: bold;
                color: green;
                margin-bottom: 20px;
             }
              .fi-btn{
                margin-top:20px;
                font-size: 1.4em;
                width:5em;
                height: 1.5em;
                border-radius: 25px;
               cursor: pointer;
      
             
              }
             
       

        .contact-info {
             background: #fff;
              padding: 2rem; 
              border-radius: 8px; 
              margin-top: 2rem; 
            }
        .contact-info h2 {
             margin-bottom: 1rem;
             }
           .section-for{
            display: flex;
            justify-content: space-around;
            align-items: center;
           }
    
          .form-foot{
            width: 30%;
            height: auto;
             }
             .form-foot h1{
                margin-bottom: 1.6em;
             }
             .cta-btn{
                width: 45%;
                height: 2.5em;
                margin-left: 10em;
                border-radius: 25px;
                background-color: #fff;
                color: black;
                cursor: pointer;

             }
             .form-foot input{
                width: 80%;
                margin-left: 2em;
                height: 2.4em;
                border-radius: 25px;
                text-align: center;
                border: none;
                outline: none;
             }
             .form-foot textarea{
                width: 100%;
                padding-left: 1rem;
             }
.grid2{
 display:grid;
 grid-template-columns:repeat(3,1fr);
 gap:30px;
 margin-top: 5%;
}
.card2{
 background:#fff;
 border-radius:18px;
 overflow:hidden;
 box-shadow:0 10px 25px rgba(0,0,0,.08);
 transition:.4s;
 position:relative;
}
.card2:hover{
 transform:translateY(-10px);
 box-shadow:0 20px 40px rgba(0,0,0,.15);
}
.badge{
 position:absolute;
 top:15px;
 left:15px;
 background:var(--primary);
 color:#fff;
 padding:5px 12px;
 border-radius:20px;
 font-size:.8rem;
}
.card2 img{
 width:100%;
 height:220px;
 object-fit:cover;
}
.card-content1{
 padding:20px;
 text-align:center;
}
.card2 h3{font-size:1.3rem;margin-bottom:8px}
.price{
 font-size:1.4rem;
 font-weight:bold;
 color:var(--primary);
 margin-bottom:15px;
}
.btn2{
 background:var(--dark);
 color:#fff;
 border:none;
 padding:10px 24px;
 border-radius:30px;
 cursor:pointer;
 transition:.3s;
}
.btn2:hover{background:var(--primary)}








        footer {
             background: #2c3e50; 
             color: white; 
             text-align: center;
              padding: 20px; 
              margin-top: 3rem;
             }




        
@media (max-width: 768px) {

  header {
    flex-direction: column;
    gap: 10px;
    text-align: center;
  }

  header h1 {
    font-size: 1.8rem;
  }

  header p {
    font-size: 1rem;
  }

  .hero {
    height: 250px;
    padding: 20px;
  }

  .hero h2 {
    font-size: 1.8rem;
  }

  .hero p {
    font-size: 1rem;
  }

  .filters {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
  }

  .filter-btn {
    width: auto;
    padding: 8px 16px;
  }

  .product-grid1,
  .product-grid,
  .grid2 {
    grid-template-columns: 1fr;
    padding: 1em;
  }

  .card img,
  .card2 img {
    height: 180px;
  }

  .glass-card {
    padding: 1.5em;
  }

  .glc {
    padding: 10%;
  }

  .glc span {
    font-size: 1.5rem;
  }


  .section-for {
    flex-direction: column;
    gap: 30px;
    padding: 20px;
  }

  .map iframe {
    width: 100%;
    height: 250px;
  }

  .form-foot {
    width: 100%;
  }

  .form-foot input {
    width: 90%;
    margin-left: 0;
  }

  .cta-btn {
    width: 90%;
    margin-left: 0;
  }

  footer {
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {

  header h1 {
    font-size: 1.5rem;
  }

  .hero h2 {
    font-size: 1.5rem;
  }

  .btn,
  .fi-btn {
    width: 100%;
  }
}

    </style>
</head>

<body>

<header>
   <div class="logo">
     <h1>Mayank Footwear Point</h1>
    <p>Sabse Sasta, Sabse Accha - Jhansi Ki Shaan</p>
   </div>
   <div >
    <a href="#orde"> <button class="order"> enquery</button></a>
   </div>
</header>


<section class="hero">
    <h2>Naye Kadam, Naya Andaaz</h2>
    <p>Get up to 40% OFF on Festive Sale!</p>
</section>
 
<div class="filters">
    <button class="filter-btn " >All</button>
    <button class="filter-btn">Sports</button>
    <button class="filter-btn" >Formal</button>
    <button class="filter-btn" >Ladies</button>
</div>
<div class="container" style="text-align: center;">
    <h2 class="section-title">Our Collection</h2>
    
    <div class="product-grid1">
        <div class="card">
        <img src="image/image.png" alt="shoe">
            <h3>Sports Shoes</h3>
            <p>₹999</p>
          
<button class="btn buy-btn" data-name="Sports Shoes" data-price="999">Buy </button>

        </div>
        <div class="card">
            <img src="image/second.png" alt="Slippers">
            <h3>Leather Chappal</h3>
            <p>₹499</p>
        <button class="btn buy-btn" data-name="Leather Chappal" data-price="499">Buy </button>

        </div>
        <div class="card">
            <img src="image/3.png" alt="Sneakers">
            <h3>White Sneakers</h3>
            <p>₹1,299</p>
          <button class="btn buy-btn" data-name="White Sneakers" data-price="1299">Buy </button>

        </div>
    </div>

    
<section class="container1">

 <div class="grid2">

  <div class="card2">
   <div class="badge">Best Seller</div>
   <img src="image/5.png">
   <div class="card-content1">
    <h3>Running Shoes</h3>
    <div class="price">₹999</div>
    <button class="btn buy-btn1" data-name="Running Shoes" data-price="999">Buy </button>
   </div>
  </div>

  <div class="card2">
   <div class="badge">New</div>
   <img src="image/6.png">
   <div class="card-content1">
    <h3>Gym Shoes</h3>
    <div class="price">₹1,499</div>
    <button class="btn buy-btn1" data-name="Gym Shoes" data-price="1499">Buy </button>
   </div>
  </div>

  <div class="card2">
   <div class="badge">Trending</div>
   <img src="image/7.png">
   <div class="card-content1">
    <h3>Sports Sneakers</h3>
    <div class="price">₹1,299</div>
    <button class="btn buy-btn1" data-name="Sports Sneakers" data-price="1299">Buy </button>
   </div>
  </div>

 </div>
</section>
   
<div class="product-grid">
    <div class="glass-card">
        
        <img src="image/8.png" alt="Shoe">
        <h3>Air-Max Comfort</h3>
        <p style="color: #94a3b8; font-size: 0.9rem; margin: 10px 0;">Perfect for daily running and gym.</p>
        <div style="display: flex; justify-content: space-between; align-items: center;">
           <div class="glc" >
             <span >₹1,899</span> 
            <button class="fi-btn" >Buy</button>
           </div>
        </div>
    </div>

    <div class="glass-card">
        <img src="image/9.png" alt="Shoe">
        <h3>Premium Loafers</h3>
        <p style="color: #94a3b8; font-size: 0.9rem; margin: 10px 0;">Elegant design for formal meetings.</p>
        <div style="display: flex; justify-content: space-between; align-items: center;">
         <div class="glc">
               <span>₹2,499</span>
            <button class="fi-btn">Buy</button>
         </div>
        </div>
    </div>

    <div class="glass-card">

        <img src="image/10.png" alt="Shoe">
        <h3>Trendy Sneakers</h3>
        <p style="color: #94a3b8; font-size: 0.9rem; margin: 10px 0;">The best choice for party wear.</p>
        <div style="display: flex; justify-content: space-between; align-items: center;">
           <div class="glc">
             <span >₹1,299</span>
            <button class="fi-btn" >Buy</button>
           </div>
        </div>
    </div>
</div>


    <div class="contact-info">
        <h2>Contact Details</h2>
        <p><strong>Address:</strong> Elite Chauraha, Near Nagar Palika, Jhansi (U.P.)</p>
        <p><strong>Phone:</strong> +91 7084110442</p>
        <p><strong>Timings:</strong> 10:00 AM - 9:00 PM (All Days Open)</p>
    </div>
</div>

<div class="section-for">
    <div class="map">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115293.1414399481!2d78.47988581335585!3d25.44124988748031!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x397776d458ba7703%3A0x96e9cda55c3481ca!2sJhansi%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1769615868340!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="form-foot" id="orde">
        <form action="formcode.php" method="post">
             <h1>Send us a Message</h1>
        <input type="text" name="name" placeholder="Your Name" required> <br><br>
        <input type="email" name="email" placeholder="Email Address" required><br> <br>
        <textarea rows="4" name="textarea" placeholder="How can we help you?" required></textarea> <br> <br>
        <button class="cta-btn">Enquery REQUEST</button>
        </form>
    </div>
</div>
<footer>
    <p>&copy; 2026 Mayank Footwear Point. All Rights Reserved.</p>
</footer>

</body>
<script>
    
document.querySelectorAll(".buy-btn").forEach(btn => {
  btn.addEventListener("click", () => {

    const product = btn.getAttribute("data-name");
    const price = btn.getAttribute("data-price");

    const phone = "917084110442"; 
    
    const message = `Hello Mayank Footwear Point
Mujhe yeh product buy karna hai:%0A
📦 Product: ${product}%0A
💰 Price: ₹${price}%0A%0A
Please order process bataiye.`;

    const url = `https://wa.me/${phone}?text=${message}`;
    window.open(url, "_blank");
  });
});


</script>
</html>