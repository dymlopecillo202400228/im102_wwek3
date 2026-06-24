<?php
if (session_status() == PHP_SESSION_NONE) session_start();
?>

<style>
.navbar{
    width:95%;
    background:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 20px;
    border-radius:8px;
    margin-bottom:20px;
}

.brand a{
    text-decoration:none;
    color:#222;
    font-size:20px;
    font-weight:700;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:10px;
}

.nav-links a{
    text-decoration:none;
    color:#17a2b8;
    padding:8px 12px;
    font-size:14px;
    border-radius:6px;
}

.nav-links a:hover{ 

    background: #17a2b8;
    color: rgb(0, 0, 0);
}

.nav-actions{
    display:flex;
    align-items:center;
    gap:10px;
}

.nav-user{
    font-size:19px;
    font-weight:600;
    color:#444;
}

.nav-role{
    font-size:14px;
    font-weight:400;
    color:#777;
    margin-left:6px;
}

.logout-form{
    margin:0;
}

.logout-btn{
    border:none;
    background:#ef4444;
    color:#fff;
    padding:8px 14px;
    font-size:14px;
    border-radius:6px;
    cursor:pointer;
    transition:.3s;
}

.logout-btn:hover{
    background:#dc2626;
}
</style>
<nav class="navbar">

    <div class="brand">
        <a>INVENTORY</a>
    </div>

    <div class="nav-links">
            <a href="index.php">Products</a>
            <a href="report.php">Reports</a>
        <a href="add.php" class="add-link"> Add Product</a>
    </div>

    <div class="nav-actions">

        <?php if (!empty($_SESSION['username'])): ?>
            <span class="nav-user">
                 <?php echo htmlspecialchars($_SESSION['username']); ?>
                 <?php if (!empty($_SESSION['role'])): ?>
                     <span class="nav-role">(<?php echo htmlspecialchars($_SESSION['role']); ?>)</span>
                 <?php endif; ?>
            </span>
        <?php endif; ?>

        <form method="POST" action="logout.php" class="logout-form">
            <button type="submit" class="logout-btn">Logout</button>
        </form>

    </div>

</nav>