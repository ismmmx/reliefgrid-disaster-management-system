function loadAdminData() {
    var xttp = new XMLHttpRequest();
    var searchKey = encodeURIComponent(
        document.getElementById("adminSearchKey").value.trim(),
    );
    var searchField = encodeURIComponent(
        document.getElementById("adminSearchField").value,
    );
    var tbody = document.getElementById("adminSearchResultsBody");
    var statusText = document.getElementById("adminSearchStatus");

    xttp.onreadystatechange = function () {
        if (this.readyState === 4 && this.status === 200) {
            var data = JSON.parse(this.responseText);
            tbody.innerHTML = "";

            if (!Array.isArray(data) || data.length === 0) {
                statusText.textContent =
                    "No matching administrator records found.";
                tbody.innerHTML =
                    "<tr><td colspan='7' style='text-align:center;'>No matching records found.</td></tr>";
                return;
            }

            statusText.textContent = "Total matching records: " + data.length;

            for (var i = 0; i < data.length; i++) {
                var row = data[i];
                var tr = document.createElement("tr");

                var docLink = row.id_proof
                    ? "<a href='../../" +
                      escapeHtml(row.id_proof) +
                      "' target='_blank'>View File</a>"
                    : "N/A";

                tr.innerHTML =
                    "<td>" +
                    escapeHtml(String(row.id)) +
                    "</td>" +
                    "<td>" +
                    escapeHtml(row.fullname) +
                    "</td>" +
                    "<td>" +
                    escapeHtml(row.email) +
                    "</td>" +
                    "<td>" +
                    escapeHtml(row.phone) +
                    "</td>" +
                    "<td>" +
                    escapeHtml(row.region) +
                    "</td>" +
                    "<td>" +
                    escapeHtml(row.gender) +
                    " / " +
                    escapeHtml(row.secret_key) +
                    "</td>" +
                    "<td>" +
                    docLink +
                    "</td>";

                tbody.appendChild(tr);
            }
        }
    };

    xttp.open(
        "GET",
        "../../control/admin/admin_search_control.php?searchkey=" +
            searchKey +
            "&field=" +
            searchField,
        true,
    );
    xttp.send();
}

function escapeHtml(text) {
    if (text === null || text === undefined) {
        return "";
    }
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

window.addEventListener("DOMContentLoaded", function () {
    loadAdminData();
});
