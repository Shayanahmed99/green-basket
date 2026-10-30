const adminToken = document.querySelector('meta[name="csrf-token"]')?.content || "";

async function loadAdminDashboard() {
    const [statsResponse, stallsResponse, activitiesResponse] = await Promise.all([
        fetch(window.routes.adminStats, { headers: { Accept: "application/json" } }),
        fetch(window.routes.pendingStalls, { headers: { Accept: "application/json" } }),
        fetch(window.routes.activities, { headers: { Accept: "application/json" } })
    ]);
    if (!statsResponse.ok || !stallsResponse.ok || !activitiesResponse.ok) return;

    const stats = (await statsResponse.json()).data;
    document.getElementById("total-stalls").textContent = stats.totalStalls;
    document.getElementById("pending-stalls").textContent = stats.pendingStalls;
    document.getElementById("total-products").textContent = stats.totalProducts;
    document.getElementById("total-users").textContent = stats.totalUsers;

    const stalls = (await stallsResponse.json()).data;
    const table = document.getElementById("pending-stalls-tbody");
    table.innerHTML = stalls.length ? stalls.map(stall => `
        <tr>
            <td>${stall.stall_name}</td>
            <td>${stall.owner_name}</td>
            <td>Local produce</td>
            <td>${new Date(stall.created_at).toLocaleDateString()}</td>
            <td>
                <button class="approve-btn" data-action="approve" data-id="${stall.stall_id}">Approve</button>
                <button class="reject-btn" data-action="reject" data-id="${stall.stall_id}">Reject</button>
            </td>
        </tr>`).join("") : "<tr><td colspan='5'>No pending stalls.</td></tr>";
    table.querySelectorAll("button").forEach(button => {
        button.addEventListener("click", async () => {
            const action = button.dataset.action;
            await fetch(`/admin/stalls/${button.dataset.id}/${action}`, {
                method: "PATCH",
                headers: { "Accept": "application/json", "X-CSRF-TOKEN": adminToken }
            });
            loadAdminDashboard();
        });
    });

    const activityData = (await activitiesResponse.json()).data;
    document.getElementById("recent-activities").innerHTML = [
        ...activityData.stalls.map(stall => `<li>Stall <strong>${stall.stall_name}</strong> is ${stall.status}.</li>`),
        ...activityData.products.map(product => `<li>Product <strong>${product.name}</strong> was updated.</li>`)
    ].join("") || "<li>No recent activity.</li>";
}

loadAdminDashboard().catch(error => console.error("Admin dashboard error:", error));
