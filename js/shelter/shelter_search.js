(function () {
    const input = document.getElementById("shelterSearchInput");
    const fieldSelect = document.getElementById("shelterSearchField");
    const tbody = document.getElementById("shelterSearchResults");

    if (!input || !fieldSelect || !tbody) return;

    function escapeHtml(value) {
        return String(value ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function renderRows(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" style="padding: 0.75rem; text-align: center;">No matching shelters found.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((row) => `
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 0.6rem;">${escapeHtml(row.shelter_name)}</td>
                <td style="padding: 0.6rem;">${escapeHtml(row.manager_name)}</td>
                <td style="padding: 0.6rem;">${escapeHtml(row.email)}</td>
                <td style="padding: 0.6rem;">${escapeHtml(row.phone)}</td>
                <td style="padding: 0.6rem;">${escapeHtml(row.zone)}</td>
                <td style="padding: 0.6rem;">${escapeHtml(row.capacity)}</td>
                <td style="padding: 0.6rem;">${escapeHtml(row.shelter_type)}</td>
            </tr>
        `).join("");
    }

    function runSearch() {
        const keyword = encodeURIComponent(input.value.trim());
        const field = encodeURIComponent(fieldSelect.value || "all");
        const url = `../../control/shelter/shelter_search_control.php?keyword=${keyword}&field=${field}`;

        fetch(url, { credentials: "same-origin" })
            .then((res) => res.json())
            .then((payload) => {
                if (payload && payload.status === "success") {
                    renderRows(payload.data);
                }
            })
            .catch((err) => {
                console.error("Shelter search error:", err);
            });
    }

    let timer = null;
    input.addEventListener("input", function () {
        clearTimeout(timer);
        timer = setTimeout(runSearch, 200);
    });

    fieldSelect.addEventListener("change", runSearch);
})();