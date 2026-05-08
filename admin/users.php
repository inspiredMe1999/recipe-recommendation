<?php
    include "header.php"
?>
<style>
    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow: auto;
      background-color: rgba(0,0,0,0.6);
    }

    .modal-content {
      background-color: #fff;
      margin: 15px auto;
      padding: 20px;
      border-radius: 10px;
      width: 90%;
      max-width: 500px;
      position: relative;
    }

    .close {
      color: #aaa;
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
    }

    .close:hover {
      color: #000;
    }

    .modal form input, .modal form textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .modal form button {
      padding: 10px 15px;
      background-color: #007bff;
      border: none;
      color: white;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
    }

    .modal form button:hover {
      background-color: #0056b3;
    }
    .badge {
      padding: 5px 10px;
      border-radius: 12px;
      font-size: 0.85em;
      color: #fff;
    }

    .available { background-color: #ffc107; }
    .occupied { background-color: #28a745; }
    
    th, td {
        white-space:nowrap;
        padding:1rem;
    }
    
    #userModal .h3 , #userModal p {
        margin:10px;
        letter-spacing:1px;
    }
</style>
<main>
<div class="page-header">
    <h1>Users</h1>
    <small>Home <i class="las la-angle-right"></i> <a href="users.php">Users</a></small>
    <!-- <a href="add-product.php"><i class="las la-plus"></i> Add Product</a> -->
</div>

<div class="page-content">
    <div class="records table-responsive">


    
    <div>
    <table width="100%" id="users">
        <thead>
            <tr>
                <th>#</th>
                <th><span class="las la-sort"></span> Full NAME</th>
                <th><span class="las la-sort"></span> EMAIL</th>

                <th><span class="las la-sort"></span> ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM users";

    $result = mysqli_query($conn, $sql);
$count = 1;
if (mysqli_num_rows($result) > 0) {
while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?= $count++; ?></td>
                <td>
                    <div class="client">
                        <div class="client-info">
                            <h4><?= sanitizeInput($row['full_name']); ?></h4>
                            <!-- <small>bruno@crossover.org</small> -->
                        </div>
                    </div>
                </td>
                <td>                  
                <?= $row['email']; ?>
                </td>
                <td>
                    <div class="actions">
                                                <span class="las la-eye view-btn" data-id="<?= $row['user_id']; ?>"></span>
<span class="las la-trash delete-user-btn" data-id="<?= $row['user_id']; ?>"></span>
                    </div>
                </td>
            </tr>
            <?php } } else {
    echo "<tr><td colspan='9'>No User found.</td></tr>";
}?>
        </tbody>
    </table>
</div>

</div>
</div>

<!-- Modal -->
<div id="userModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close-btn close">&times;</span>
        <h3>User Details</h3>
        <p><strong>Name:</strong> <span id="modal-name"></span></p>
        
        <p><strong>Email:</strong> <span id="modal-email"></span></p>
    </div>
</div>

</main>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
 
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".delete-user-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const userId = this.getAttribute("data-id");

      Swal.fire({
        title: "Are you sure?",
        text: "This user will be permanently deleted!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
      }).then((result) => {
        if (result.isConfirmed) {
          // Perform AJAX request
          fetch("../ajax/delete_user.php", {
            method: "POST",
            headers: {
              "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "user_id=" + encodeURIComponent(userId)
          })
          .then(response => response.json())
          .then(data => {
            if (data.status === "success") {
              Swal.fire("Deleted!", data.message, "success").then(() => {
                location.reload(); // Reload to reflect deletion
              });
            } else {
              Swal.fire("Error!", data.message, "error");
            }
          })
          .catch(() => {
            Swal.fire("Error!", "Something went wrong. Please try again.", "error");
          });
        }
      });
    });
  });
});


document.querySelectorAll(".view-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const userId = btn.getAttribute("data-id");

        fetch("../ajax/fetch_user_details.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `user_id=${userId}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                const u = data.tenant;
                document.getElementById("modal-name").textContent = u.full_name;
                
                document.getElementById("modal-email").textContent = u.email;

                document.getElementById("userModal").style.display = "block";
            } else {
                alert(data.message);
            }
        });
    });
});

// Close modal
document.querySelector(".close-btn").onclick = () => {
    document.getElementById("userModal").style.display = "none";
};
</script>   

<?php 
    include "footer.php";
?>    