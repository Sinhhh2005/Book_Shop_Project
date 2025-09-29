$(document).ready(function() {
        // Cập nhật danh mục
        $(".update-category").click(function() {
            var id = $(this).data("id");
            var name = $("#row-" + id + " .category-name").val();

            $.ajax({
                url: "../../controllers/CategoryController.php",
                type: "POST",
                data: { id: id, name: name, action: "update" },
                success: function(response) {
                    alert("Cập nhật thành công!");
                },
                error: function() {
                    alert("Lỗi khi cập nhật danh mục.");
                }
            });
        });

        // Xóa danh mục
        $(".delete-category").click(function() {
            var id = $(this).data("id");
            if (!confirm("Bạn có chắc muốn xóa?")) return;

            $.ajax({
                url: "../../controllers/CategoryController.php",
                type: "POST",
                data: { id: id, action: "delete" },
                success: function(response) {
                    alert("Xóa thành công!");
                    $("#row-" + id).remove();
                },
                error: function() {
                    alert("Lỗi khi xóa danh mục.");
                }
            });
        });

        // Thêm danh mục mới
        $("#add-category").click(function() {
            var name = $("#new-category-name").val().trim();
            if (name === "") {
                alert("Vui lòng nhập tên danh mục!");
                return;
            }

            $.ajax({
                url: "../../controllers/CategoryController.php",
                type: "POST",
                data: { name: name, action: "add" },
                success: function(response) {
                    alert("Thêm danh mục thành công!");
                    location.reload();
                },
                error: function() {
                    alert("Lỗi khi thêm danh mục.");
                }
            });
        });
    });