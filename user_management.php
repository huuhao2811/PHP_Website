<?php
$page_css = "css/admin.css";
include 'header.php';

if (!isset($_SESSION['user'])) {
    header("Location: signin.php");
    exit;
}
if ($_SESSION['user']['role_id'] != 1) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<body>
    <div class="content-wrapper">
        <h1>Admin Panel - User Management</h1>

        <div class="table-container">
            <table id="userTable">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div id="editUserModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit User</h2>
            <form id="editUserForm">
                <input type="hidden" name="user_id" id="edit_user_id">
                <label>Username</label>
                <input type="text" name="username" id="edit_username" required>
                <label>Email</label>
                <input type="email" name="email" id="edit_email" required>
                <label>Password</label>
                <input type="password" name="password" id="edit_password" placeholder="New password">
                <label>Role</label>
                <select name="role_id" id="edit_role_id" required>
                    <option value="1">Admin</option>
                    <option value="2">Manager</option>
                    <option value="3">Client</option>
                </select>
                <label>Status</label>
                <select name="is_active" id="edit_is_active">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
                <button type="submit">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("editUserModal");
        const closeBtn = document.querySelector(".modal .close");
        const roleSelect = document.getElementById("edit_role_id");
        async function deleteUser(user_id) {
            if (!confirm("Are you sure you want to delete this user?")) return;

            try {
                const formData = new FormData();
                formData.append("user_id", user_id);

                const res = await fetch("api/delete_user.php", {
                    method: "POST",
                    body: formData
                });
                const json = await res.json();
                if (json.status === "success") {
                    alert("User deleted successfully");
                    loadUsers(); // reload bảng
                } else {
                    alert("Failed: " + json.message);
                }
            } catch (err) {
                console.error(err);
                alert("Error deleting user");
            }
        }

        async function loadUsers() {
            try {
                const res = await fetch("api/get_users.php");
                const json = await res.json();
                if (json.status !== "success") throw new Error(json.message || "API error");

                const tbody = document.querySelector("#userTable tbody");
                tbody.innerHTML = "";

                json.data.forEach(user => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
                    <td>${user.user_id}</td>
                    <td>${user.username}</td>
                    <td>${user.email}</td>
                    <td>${user.role_name}</td>
                    <td>${user.is_active == 1 ? "Active" : "Inactive"}</td>
                    <td>
                        <button class="btn signin" onclick='openEditModal(${JSON.stringify(user)})'>Edit</button> |
                        <button class="btn signin" onclick='deleteUser(${user.user_id})'>Delete</button>
                    </td>
                `;
                    tbody.appendChild(row);
                });

            } catch (err) {
                console.error(err);
                alert("Failed to load users");
            }
        }

        loadUsers();

        function openEditModal(user) {
            document.getElementById("edit_user_id").value = user.user_id;
            document.getElementById("edit_username").value = user.username;
            document.getElementById("edit_email").value = user.email;
            document.getElementById("edit_password").value = "";
            document.getElementById("edit_role_id").value = user.role_id ?? "1";
            document.getElementById("edit_is_active").value = user.is_active;
            modal.style.display = "block";
        }

        closeBtn.onclick = () => modal.style.display = "none";
        window.onclick = e => {
            if (e.target == modal) modal.style.display = "none";
        }

        document.getElementById("editUserForm").addEventListener("submit", async e => {
            e.preventDefault();
            const formData = new FormData(e.target);

            const res = await fetch("api/update_user.php", {
                method: "POST",
                body: formData
            });

            const json = await res.json();
            if (json.status === "success") {
                alert("User updated successfully");
                modal.style.display = "none";
                loadUsers();
            } else {
                alert("Failed: " + json.message);
            }
        });
    </script>

</body>

</html>

<?php include 'footer.php'; ?>