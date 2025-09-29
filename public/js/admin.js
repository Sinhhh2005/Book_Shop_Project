$(document).ready(function () {
    function loadPage(page) {
        console.log("Đang tải trang:", page);

        if ($("#content").data("current") === page) return; // Nếu đã tải trang này rồi thì không load lại

        $.ajax({
            url: `/book_apps/Books_shop/views/admin/${page}`,
            method: "GET",
            beforeSend: function () {
                $("#content").addClass("loading"); // Thêm hiệu ứng loading (CSS)
            },
            success: function (response) {
                $("#content").removeClass("loading").html(response).data("current", page);
                history.replaceState(null, "", `?page=${page}`);
            },
            error: function () {
                $("#content").removeClass("loading").html(`<p style="color: red;">Không thể tải trang: ${page}</p>`);
            }
        });
    }

    $(".menu-item").click(function () {
        let page = $(this).data("page");

        if (page === "index.php") {
            window.location.href = "/book_apps/Books_shop/index.php";
            return;
        }

        $(".menu-item").removeClass("active");
        $(this).addClass("active");

        loadPage(page);
    });

    let urlParams = new URLSearchParams(window.location.search);
    let savedPage = urlParams.get("page") || "admin_users.php";

    loadPage(savedPage);
    $(`.menu-item[data-page="${savedPage}"]`).addClass("active");
});
