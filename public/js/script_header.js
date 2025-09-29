document.addEventListener("DOMContentLoaded", function () {
    let searchInput = document.getElementById("searchInput");
    let searchHistoryDiv = document.getElementById("searchHistory");
    let searchForm = searchInput.closest("form");

    searchInput.addEventListener("focus", function () {
        if (searchInput.value.trim() === "") {
            fetch("/controllers/get_search_history.php")
                .then(response => response.json())
                .then(data => {
                    searchHistoryDiv.innerHTML = "";
                    searchHistoryDiv.style.display = data.length > 0 ? "block" : "none";

                    if (data.length > 0) {
                        let historyList = document.createElement("ul");
                        data.forEach(item => {
                            let li = document.createElement("li");
                            li.textContent = item.keyword;
                            li.addEventListener("click", function () {
                                searchInput.value = item.keyword;
                                searchHistoryDiv.style.display = "none";
                                searchForm.submit();
                            });
                            historyList.appendChild(li);
                        });
                        searchHistoryDiv.appendChild(historyList);
                    }
                })
                .catch(error => console.error("Lỗi khi tải lịch sử tìm kiếm:", error));
        }
    });

    document.addEventListener("click", function (event) {
        if (!searchHistoryDiv.contains(event.target) && event.target !== searchInput) {
            searchHistoryDiv.style.display = "none";
        }
    });
});
