<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"/>
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <title>JR presents</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"/>
        <link rel="stylesheet" href="style.css">
         <link rel="stylesheet" href="admin.css">
    </head>
        
    
    <body>
      <section class="admin-header">
<header class="admin-top-navbar">
    <div class="profile-btn">
      <a href="profile.html">
        <i class="fa-solid fa-user"></i>
      </a>
    </div>

    <div class="logo">
      <h2>JR presents - Admin</h2>
    </div>

    <div class="cart-btn">
      <a href="admin-cart.html">
        <i class="fa-solid fa-cart-shopping"></i>
      </a>
    </div>
  </header>

  <nav class="admin-nav">
    <a href="Dashboard.html">Dashboard</a>
    <a href="admin-shop.html">Manage Products</a>
    <a href="admin-cart.html">Orders Received</a>
<a href="user-details.html">User Details</a>
  <a href="index.html" onclick="logout()">Logout</a>
  </nav>
</section>
                 <section class="admin-title section-p1">
  <h2>Admin Dashboard</h2>
  <p>Manage products, orders, and customer details.</p>
</section>  

        
      <div class="search-box">
    <input
    type="text"
    id="searchInput"
    placeholder="Search Products..."
    onkeyup="searchProducts()">
</div>
       <section id="product1" class="section-p1">
           <h2>Our Best Sellers</h2>
            <div  class="pro-container">
           <div class="pro product-card">
  <img src="images/f1.jpg" alt="Ginger">

                   <div class="des">
                    <span>JR presents</span>
                   <h5>summer shirts</h5>
                   <h4>₹500</h4>
                    </div>
                    <div>
                      <button class="edit-product">Edit</button>
                       <button class="delete-product">Delete</button>
                    </div>
</div>
              
               <div class="pro product-card">
                         <img src="images/f2.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                   
                          <h4>₹650</h4>
                </div>
                    <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/f3.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                               <h5>Casual wear for Men</h5>
                          <h4>₹499</h4>
                </div>
               <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/f4.jpg"alt="">
                <div class="des">
                          <span>JR presents</span>
                              <h5>Casual wear for Men</h5>
                          <h4>₹399</h4>
                </div>
                    <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/f5.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                    
                          <h4>₹450</h4>
                </div>
                     <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
             <div class="pro product-card">
                         <img src="images/f6.jpg"alt="">
                <div class="des">
                          <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                     
                          <h4>₹500</h4>
                </div>
                     <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
            
                <div class="pro product-card">
                         <img src="images/f7.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                    
                          <h4>₹700</h4>
                </div>
                     <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
            
                <div class="pro product-card">
                         <img src="images/f8.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                    
                          <h4>₹650</h4>
                </div>
                   <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>

            <div class="pro product-card">
                         <img src="images/n1.jpg"alt="">
                <div class="des">
                          <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                    
                          <h4>₹850</h4>
                </div>
                     <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/n2.jpg"alt="">
                <div class="des">
                         <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                   
                          <h4>₹700</h4>
                </div>
                     <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/n3.jpg"alt="">
                <div class="des">
                          <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                   
                          <h4>₹799</h4>
                </div>
                  <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/n4.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                     
                          <h4>₹699</h4>
                </div>
              <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
               <div class="pro product-card">
                         <img src="images/n5.jpg"alt="">
                <div class="des">
                            <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                   
                          <h4>₹850</h4>
                </div>
                      <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
             <div class="pro product-card">
                         <img src="images/n6.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                    
                          <h4>₹800</h4>
                </div>
                   <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
            
                <div class="pro product-card">
                         <img src="images/n7.jpg"alt="">
                <div class="des">
                           <span>JR presents</span>
                          <h5>Casual wear for Men</h5>
                   
                          <h4>₹700</h4>
                </div>
                 <div><button class="edit-product">Edit</button>
                             <button class="delete-product">Delete</button></div>
              </div>
            
        
             
            
         </div>
         </section>
<script src="script.js"></script>
<script src="admin.js"></script>
     
    </body>
</html> 
      