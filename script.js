
if (
    !localStorage.getItem("userEmail") 
)

document.addEventListener("DOMContentLoaded", () => {

    const userName = localStorage.getItem("userName");
    const userEmail = localStorage.getItem("userEmail");

    const nameEl = document.getElementById("userName");
    const emailEl = document.getElementById("userEmail");

    if (nameEl) {
        nameEl.textContent = userName || "Guest";
    }

    if (emailEl) {
        emailEl.textContent = userEmail || "guest@example.com";
    }

    loadCart();
});



function removeItem(index) {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    cart.splice(index, 1);

    localStorage.setItem("cart", JSON.stringify(cart));

    loadCart();
}


function logout() {
    localStorage.clear();
    window.location.href = "index.php";
}
function addToCart(name,image,price){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    let existing = cart.find(item => item.name === name);

    if(existing){
        existing.qty++;
    }else{
        cart.push({
            name,
            image,
            price,
            qty:1
        });
    }

    localStorage.setItem("cart",JSON.stringify(cart));

    updateCartCount();

    window.location.href="cart.php";
}
function increaseQty(index){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    cart[index].qty++;

    localStorage.setItem("cart",JSON.stringify(cart));

    loadCart();
}

function decreaseQty(index){

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    if(cart[index].qty > 1){
        cart[index].qty--;
    }

    localStorage.setItem("cart",JSON.stringify(cart));

    loadCart();
}
document.querySelectorAll(".bottom-nav .nav-item").forEach(link => {
    if (link.href === window.location.href) {
        link.classList.add("active");
    }
});
function updateCartCount(){

    let cart =
    JSON.parse(localStorage.getItem("cart")) || [];

    let count = 0;

    cart.forEach(item=>{
        count += item.qty;
    });

    let badge =
    document.getElementById("cart-count");

    if(badge){
        badge.textContent = count;
    }
}
document.addEventListener("DOMContentLoaded",()=>{
    updateCartCount();
    loadCart();
});
function loadCart(){

    const container =
        document.getElementById("cart-container");

    const totalElement =
        document.getElementById("total");

    if(!container || !totalElement) return;

    let cart =
        JSON.parse(localStorage.getItem("cart")) || [];

    let total = 0;
    let html = "";

    cart.forEach((item,index)=>{

           total += item.price * item.qty;
        html += `
        <div class="cart-item">

            <img src="${item.image}" alt="">

            <div>
                <h3>${item.name}</h3>
                <p>₹${item.price}</p>
            </div>

            <button onclick="removeItem(${index})">
                Remove
            </button>

        </div>
        `;
    });

    container.innerphp = php;
    totalElement.textContent = total;
}


function removeItem(index){

    let cart =
        JSON.parse(localStorage.getItem("cart")) || [];

    cart.splice(index,1);

    localStorage.setItem("cart",JSON.stringify(cart));

    loadCart();
}

function placeorder() {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    if (cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    alert("🎉 Order placed successfully!");

    localStorage.removeItem("cart");

    loadCart();

    window.location.href = "home.php";
}

function searchProducts(){

    let input =
    document.getElementById("searchInput")
    .value.toLowerCase();

    let products =
    document.querySelectorAll(".product-card");

    products.forEach(product=>{

        let text =
        product.innerText.toLowerCase();

        if(text.includes(input)){
            product.style.display="block";
        }else{
            product.style.display="none";
        }

    });
}
async function hashPassword(password){

const encoder = new TextEncoder();

const data = encoder.encode(password);

const hashBuffer =
await crypto.subtle.digest(
"SHA-256",
data
);

const hashArray =
Array.from(
new Uint8Array(hashBuffer)
);

return hashArray
.map(b =>
b.toString(16)
.padStart(2,"0")
)
.join("");
}

async function registerUser(){

const name =
document.getElementById("name").value;

const email =
document.getElementById("email").value;

const password =
document.getElementById("registerPassword").value;

if(
name === "" ||
email === "" ||
password === ""
){
alert("Fill all fields");
return;
}

let users =
JSON.parse(
localStorage.getItem("users")
) || [];

const exists =
users.find(
u => u.email === email
);

if(exists){
alert("User already registered");
return;
}

const hashedPassword =
await hashPassword(password);

users.push({
name,
email,
password:hashedPassword,
role:"user"
});

localStorage.setItem(
"users",
JSON.stringify(users)
);

alert("Registration Successful");

window.location.href =
"index.php";
}

async function login(){

const email =
document.getElementById("loginEmail").value;

const password =
document.getElementById("loginPassword").value;

const hashedPassword =
await hashPassword(password);

const users =
JSON.parse(
localStorage.getItem("users")
) || [];

const user =
users.find(
u =>
u.email === email &&
u.password === hashedPassword
);

if(!user){
alert("Invalid Email or Password");
return;
}

localStorage.setItem(
"loggedInUser",
JSON.stringify(user)
);

if(user.role === "admin"){
window.location.href =
"admin.php";
}
else{
window.location.href =
"home.php";
}
}

function logout(){

localStorage.removeItem(
"loggedInUser"
);

window.location.href =
"index.php";
}

function toggleLoginPassword(){

const password =
document.getElementById(
"loginPassword"
);

const icon =
document.getElementById(
"toggleLoginPassword"
);

if(password.type==="password"){

password.type="text";

icon.classList.replace(
"fa-eye",
"fa-eye-slash"
);

}else{

password.type="password";

icon.classList.replace(
"fa-eye-slash",
"fa-eye"
);

}
}

function toggleRegisterPassword(){

const password =
document.getElementById(
"registerPassword"
);

const icon =
document.getElementById(
"toggleRegisterPassword"
);

if(password.type==="password"){

password.type="text";

icon.classList.replace(
"fa-eye",
"fa-eye-slash"
);

}else{

password.type="password";

icon.classList.replace(
"fa-eye-slash",
"fa-eye"
);

}
}
(async()=>{

let users =
JSON.parse(localStorage.getItem("users")) || [];

const encoder = new TextEncoder();

const data =
encoder.encode("Admin@123");

const hashBuffer =
await crypto.subtle.digest("SHA-256",data);

const hashArray =
Array.from(new Uint8Array(hashBuffer));

const password =
hashArray.map(
b=>b.toString(16).padStart(2,"0")
).join("");

users.push({
name:"Admin",
email:"admin@organicfoods.com",
password:password,
role:"admin"
});

localStorage.setItem(
"users",
JSON.stringify(users)
);

})();
const currentUser = JSON.parse(localStorage.getItem("currentUser"));

if (currentUser && currentUser.role === "admin") {
  document.getElementById("adminPanel").style.display = "block";
}
function placeorder() {

    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    if (cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    localStorage.removeItem("cart");

    window.location.href = "order-success.php";
}