document.addEventListener("DOMContentLoaded", function () {
    loadOrderReviews();

    function loadOrderReviews() {
        fetch("?action=orderReviews", {
            method: "GET",
            headers: {
                "Content-Type": "application/json"
            }
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById("orderReviewsContainer").innerHTML = data;
        })
        .catch(error => console.error("Lỗi tải đánh giá đơn hàng:", error));
    }

    // Lắng nghe sự kiện cho các nút xóa hoặc duyệt đánh giá
    document.addEventListener("click", function (event) {
        if (event.target.classList.contains("delete-review")) {
            let reviewId = event.target.dataset.reviewId;
            deleteReview(reviewId);
        }
    });

    function deleteReview(reviewId) {
        if (confirm("Bạn có chắc chắn muốn xóa đánh giá này?")) {
            fetch("?action=deleteReview", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ review_id: reviewId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Xóa đánh giá thành công!");
                    loadOrderReviews();
                } else {
                    alert("Lỗi khi xóa đánh giá!");
                }
            })
            .catch(error => console.error("Lỗi xóa đánh giá:", error));
        }
    }
});
