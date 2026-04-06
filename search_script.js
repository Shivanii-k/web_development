        function searchProduct() {
            const searchValue = document
                .getElementById("searchInput")
                .value
                .toLowerCase()
                .trim();

            const products = document.querySelectorAll(".category-card");
            const notFoundMsg = document.getElementById("notFoundMsg");

            let found = false;

            products.forEach(product => {
                const name = product.querySelector("h3").innerText.toLowerCase();

                if (name.includes(searchValue)) {
                    product.style.display = "block";
                    found = true;
                } else {
                    product.style.display = "none";
                }
            });

            notFoundMsg.style.display = found ? "none" : "block";
        }


function goBackProducts() {
  document.getElementById("searchInput").value = "";

  let products = document.querySelectorAll(".category-card");
  products.forEach(product => {
    product.style.display = "block";
  });

  document.getElementById("notFoundMsg").style.display = "none";
}
