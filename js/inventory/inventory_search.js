document.addEventListener("DOMContentLoaded", function () {
    const keywordInput = document.getElementById("searchKeyword");
    const fieldSelect = document.getElementById("searchField");
    const tableBody = document.getElementById("inventoryTableBody");

    function escapeHtml(text) {
        if (text === null || text === undefined) return "";
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function searchInventory() {
        const keyword = encodeURIComponent(keywordInput.value.trim());
        const field = encodeURIComponent(fieldSelect.value);

        const xhr = new XMLHttpRequest();
        xhr.open("GET", "../../control/inventory/inventory_search_control.php?keyword=" + keyword + "&field=" + field, true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status === "success") {
                        let html = "";
                        if (response.data.length === 0) {
                            html = "<tr><td colspan='8'>No records found.</td></tr>";
                        } else {
                            response.data.forEach(function (row) {
                                html += "<tr>" +
                                    "<td>" + escapeHtml(row.id) + "</td>" +
                                    "<td>" + escapeHtml(row.fullname) + "</td>" +
                                    "<td>" + escapeHtml(row.email) + "</td>" +
                                    "<td>" + escapeHtml(row.phone) + "</td>" +
                                    "<td>" + escapeHtml(row.empid) + "</td>" +
                                    "<td>" + escapeHtml(row.warehouse) + "</td>" +
                                    "<td>" + escapeHtml(row.region) + "</td>" +
                                    "<td>" + escapeHtml(row.blood) + "</td>" +
                                    "</tr>";
                            });
                        }
                        tableBody.innerHTML = html;
                    }
                } catch (e) {
                    console.error("Invalid JSON response:", e);
                }
            }
        };
        xhr.send();
    }

    keywordInput.addEventListener("keyup", searchInventory);
    fieldSelect.addEventListener("change", searchInventory);
});