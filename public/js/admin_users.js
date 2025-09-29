$(document).ready(function () {
    $('.update-role-btn').click(function () {
        let row = $(this).closest('tr');
        let userId = row.find('.user-id').val();
        let newRole = row.find('.role-select').val();
        let statusMessage = row.find('.status-message');

        $.ajax({
            url: '../../controllers/AdminController.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ action: 'updateUserRole', user_id: userId, role: newRole }),
            success: function (response) {
                statusMessage.text(response.message).css('color', response.success ? 'green' : 'red');
            }
        });
    });

    $('.update-status-btn').click(function () {
        let row = $(this).closest('tr');
        let userId = row.find('.user-id').val();
        let currentStatus = row.find('.user-status').val();
        let newStatus = currentStatus == 1 ? 0 : 1;
        let statusColumn = row.find('.status-column');
        let button = $(this);

        $.ajax({
            url: '../../controllers/AdminController.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ action: 'toggleUserStatus', user_id: userId, status: currentStatus }),
            success: function (response) {
                if (response.success) {
                    row.find('.user-status').val(newStatus);
                    statusColumn.text(newStatus == 1 ? 'Hoạt động' : 'Bị khóa');
                    button.text(newStatus == 1 ? 'Khóa' : 'Mở khóa');
                }
            }
        });
    });
});
