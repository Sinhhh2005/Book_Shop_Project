document.addEventListener("DOMContentLoaded", function () {
    // ======= TỰ ĐỘNG CUỘN SẢN PHẨM XEM NHIỀU =======
    let container = document.querySelector(".most-viewed-list");
    let scrollAmount = 1; 
    let direction = 1;

    function autoScroll() {
        container.scrollLeft += scrollAmount * direction;
        if (container.scrollLeft >= (container.scrollWidth - container.clientWidth) || container.scrollLeft <= 0) {
            direction *= -1;
        }
    }

    let scrollInterval = setInterval(autoScroll, 30);

    container.addEventListener("mouseenter", () => clearInterval(scrollInterval));
    container.addEventListener("mouseleave", () => scrollInterval = setInterval(autoScroll, 30));

    // ======= CẬP NHẬT LƯỢT XEM SẢN PHẨM =======
    document.querySelectorAll(".view-product").forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            let productId = this.getAttribute("data-id");
            let viewsCount = document.getElementById("views-" + productId);
            let productUrl = this.href;

            fetch(`/controllers/update_views.php?id=${productId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        viewsCount.textContent = parseInt(viewsCount.textContent) + 1;
                    }
                    window.location.href = productUrl;
                })
                .catch(() => window.location.href = productUrl);
        });
    });

    document.querySelectorAll(".category-item").forEach(item => {
        item.addEventListener("click", function (e) {
            e.preventDefault(); // Ngăn chặn load lại trang
            let categoryId = this.getAttribute("data-id"); // Lấy ID danh mục

            fetch("controllers/load_products.php?category_id=" + categoryId)
                .then(response => response.text()) // Nhận HTML từ PHP
                .then(data => {
                    document.getElementById("product-container").innerHTML = data; // Hiển thị sản phẩm
                })
                .catch(error => console.error("Lỗi khi tải sản phẩm:", error));
        });
    });



    // ======= SLIDESHOW BANNER =======
    let currentSlide = 0;
    const slides = document.querySelectorAll(".banner-img");

    function showSlide(index) {
        slides.forEach((slide, i) => slide.classList.toggle("active", i === index));
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    document.querySelector(".next").addEventListener("click", nextSlide);
    document.querySelector(".prev").addEventListener("click", prevSlide);
    setInterval(nextSlide, 4000);

    // ======= HIỂN THỊ SẢN PHẨM THEO DANH MỤC =======
    document.querySelectorAll(".category-menu ul li a").forEach(category => {
        category.addEventListener("click", function (e) {
            e.preventDefault();
            let categoryId = this.getAttribute("href").split("=")[1];

            fetch(`/controllers/get_products_by_category.php?id=${categoryId}`)
                .then(response => response.text())
                .then(data => {
                    document.querySelector(".product-list").innerHTML = data;
                })
                .catch(error => console.error("Lỗi tải sản phẩm:", error));
        });
    });
});
function updateViewCount(productId) {
    fetch('controllers/update_views.php?id=' + productId)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                let viewElement = document.getElementById('views-' + productId);
                if (viewElement) {
                    viewElement.innerText = parseInt(viewElement.innerText) + 1;
                }
            }
        })
        .catch(error => console.error('Lỗi:', error));
}

