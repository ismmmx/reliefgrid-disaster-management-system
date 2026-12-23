function loadEmergencyData() {
    var xttp = new XMLHttpRequest();
    var searchKey = encodeURIComponent(
        document.getElementById("emergencySearchKey").value.trim(),
    );
    var searchField = encodeURIComponent(
        document.getElementById("emergencySearchField").value,
    );
    var tbody = document.getElementById("emergencySearchResultsBody");
    var statusText = document.getElementById("emergencySearchStatus");

    xttp.onreadystatechange = function () {
        if (this.readyState === 4) {
            if (this.status === 200) {
                try {
                    var data = JSON.parse(this.responseText);
                    tbody.innerHTML = "";

                    if (!Array.isArray(data) || data.length === 0) {
                        statusText.textContent =
                            "No matching emergency requests found.";
                        tbody.innerHTML =
                            "<tr><td colspan='9' style='text-align:center;'>No matching records found.</td></tr>";
                        return;
                    }

                    statusText.textContent =
                        "Total matching requests: " + data.length;

                    for (var i = 0; i < data.length; i++) {
                        var row = data[i];
                        var tr = document.createElement("tr");

                        var urgencyClass =
                            "urgency-badge urgency-" +
                            escapeHtml(String(row.urgency || "").toLowerCase());

                        tr.innerHTML =
                            "<td>" +
                            escapeHtml(String(row.id)) +
                            "</td>" +
                            "<td>" +
                            escapeHtml(row.fullname) +
                            "</td>" +
                            "<td>" +
                            escapeHtml(row.phone) +
                            "</td>" +
                            "<td>" +
                            escapeHtml(row.email) +
                            "</td>" +
                            "<td>" +
                            escapeHtml(row.location) +
                            "</td>" +
                            "<td>" +
                            escapeHtml(String(row.familysize)) +
                            "</td>" +
                            "<td><span class='" +
                            urgencyClass +
                            "'>" +
                            escapeHtml(formatLabel(row.urgency)) +
                            "</span></td>" +
                            "<td>" +
                            escapeHtml(formatLabel(row.shelter_status)) +
                            "</td>" +
                            "<td>" +
                            escapeHtml(formatAidList(row.emergency_aid)) +
                            "</td>";

                        tbody.appendChild(tr);
                    }
                } catch (e) {
                    console.error("Invalid JSON response:", e);
                    statusText.textContent = "Error loading search results.";
                }
            } else {
                statusText.textContent = "Failed to load search results (HTTP " + this.status + ").";
            }
        }
    };

    xttp.open(
        "GET",
        "../../control/emergency/emergency_search_control.php?searchkey=" +
            searchKey +
            "&field=" +
            searchField,
        true,
    );
    xttp.send();
}

function formatLabel(value) {
    if (!value) {
        return "";
    }
    return String(value)
        .replace(/_/g, " ")
        .replace(/\b\w/g, function (ch) {
            return ch.toUpperCase();
        });
}

function formatAidList(value) {
    if (!value) {
        return "None";
    }
    return String(value)
        .split(",")
        .map(function (item) {
            return formatLabel(item.trim());
        })
        .join(", ");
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
    loadEmergencyData();
});