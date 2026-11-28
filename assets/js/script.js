
const searchInput = document.getElementById("searchInput");

const foodCards = document.querySelectorAll(".food-card");

const filterButtons = document.querySelectorAll(".filter-btn");

const cartCount = document.getElementById("cartCount");

const toast = document.getElementById("toast");

let selectedCategory = "All";

let cartItems = 0;


// SEARCH AND CATEGORY FILTER

function filterFoods() {

    const searchText = searchInput.value.toLowerCase().trim();

    let visibleCount = 0;

    foodCards.forEach(card => {

        const name = card.dataset.name.toLowerCase();

        const category = card.dataset.category;

        const matchesSearch = name.includes(searchText);

        const matchesCategory =
            selectedCategory === "All" ||
            category === selectedCategory;

        if (matchesSearch && matchesCategory) {

            card.style.display = "";

            visibleCount++;

        } else {

            card.style.display = "none";

        }

    });

    const noResults = document.getElementById("noResults");

    noResults.style.display =
        visibleCount === 0 ? "block" : "none";
}


// SEARCH EVENT

searchInput.addEventListener("input", filterFoods);


// CATEGORY FILTER EVENT

filterButtons.forEach(button => {

    button.addEventListener("click", function () {

        filterButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        this.classList.add("active");

        selectedCategory = this.dataset.category;

        filterFoods();

    });

});


// ADD TO CART COUNTER

document.querySelectorAll(".add-btn").forEach(button => {

    button.addEventListener("click", function () {

        cartItems++;

        cartCount.textContent = cartItems;

        showToast(this.dataset.name + " added to cart!");

    });

});


// TOAST MESSAGE

function showToast(message) {

    toast.textContent = message;

    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 1800);

}


// INITIAL DISPLAY

filterFoods();
