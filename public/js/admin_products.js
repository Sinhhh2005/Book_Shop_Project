$(document).ready(function () {
    // Khi nhấn nút "Sửa", điền dữ liệu vào form
    $(".edit-product").click(function () { 
        let id = $(this).data("id");

        $("input[name='action']").val("edit");
        $("input[name='id']").val(id);
        $("input[name='name']").val($(this).data("name"));
        $("input[name='price']").val($(this).data("price"));
        $("input[name='discount']").val($(this).data("discount"));
        $("input[name='stock']").val($(this).data("stock"));
        $("select[name='category_id']").val($(this).data("category_id"));
        $("textarea[name='description']").val($(this).data("description"));
        $("input[name='existing_images']").val($(this).data("image"));

        // ✅ Hiển thị ảnh sản phẩm cũ
        let preview = $("#image-preview");
        preview.html("");
        let images = $(this).data("image").split(",");
        images.forEach(img => {
            if (img.trim() !== "") {
                preview.append(`<img src="/book_apps/Books_shop/images/${img.trim()}" width="80" height="80">`);
            }
        });

        // Cuộn lên form để dễ nhập dữ liệu
        $("html, body").animate({ scrollTop: $("#product-form").offset().top }, 500);
    });

    // Xử lý submit form (Thêm/Sửa sản phẩm)
$("#product-form").submit(function (e) {
    e.preventDefault();

    let formData = new FormData(this);
    let action = $("input[name='action']").val();
    let id = $("input[name='id']").val();

    if (action === "edit" && !id) {
        alert("Lỗi: Không tìm thấy ID sản phẩm cần sửa.");
        return;
    }

    // Kiểm tra nếu không chọn ảnh mới, gửi ảnh cũ
    let existingImages = $("input[name='existing_images']").val();
    if (existingImages) {
        formData.append("old_image", existingImages);
    }

    $.ajax({
        url: "../../controllers/ProductController.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            try {
                let res = JSON.parse(response);
                alert(res.message);
                if (res.status === "success") {
                    location.reload();
                }
            } catch (e) {
                console.error("Lỗi xử lý JSON:", response);
            }
        },
        error: function () {
            alert("Có lỗi xảy ra, vui lòng thử lại!");
        }
    });
});


    // Xử lý xóa sản phẩm
    $(".delete-product").click(function () {
        if (confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
            $.post("../../controllers/ProductController.php", {
                action: "delete",
                id: $(this).data("id"),
            }, function (response) {
                try {
                    let res = JSON.parse(response);
                    alert(res.message);
                    if (res.status === "success") {
                        location.reload();
                    }
                } catch (e) {
                    console.error("Lỗi xử lý JSON:", response);
                }
            });
        }
    });

    // Xử lý xem trước ảnh khi chọn file mới
    $("#image-upload").on("change", function (event) {
        let files = event.target.files;
        let preview = $("#image-preview");
        preview.html(""); // Xóa ảnh cũ nếu có

        if (files.length > 0) {
            Array.from(files).forEach(file => {
                let reader = new FileReader();
                reader.onload = function (e) {
                    preview.append(
                        `<img src="${e.target.result}" width="80" height="80" style="margin-right:5px;">`
                    );
                };
                reader.readAsDataURL(file);
            });
        }
    });

    // Nút hủy: Reset form về trạng thái thêm mới
    $("#reset-form").click(function () {
        $("#product-form")[0].reset();
        $("input[name='action']").val("add");
        $("input[name='id']").val("");
        $("#image-preview").html("");
    });
});
